#!/usr/bin/env node

import { execFileSync } from "node:child_process";
import { existsSync, rmSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const rootDir = dirname(dirname(fileURLToPath(import.meta.url)));
const DEFAULT_PORTS = [8000, 5173];

function run(command, args, options = {}) {
    return execFileSync(command, args, {
        encoding: "utf8",
        stdio: ["ignore", "pipe", "pipe"],
        windowsHide: true,
        ...options,
    });
}

function unique(values) {
    return [...new Set(values.filter(Boolean))];
}

function parsePorts(args) {
    const ports = args
        .map((value) => Number(value))
        .filter((value) => Number.isInteger(value) && value > 0);

    return ports.length > 0 ? ports : DEFAULT_PORTS;
}

function findWindowsPids(port) {
    let output = "";

    try {
        output = run("netstat", ["-ano", "-p", "tcp"]);
    } catch {
        return [];
    }

    return unique(
        output
            .split(/\r?\n/)
            .map((line) => line.trim().split(/\s+/))
            .filter((parts) => {
                const [protocol, localAddress, , state] = parts;

                return (
                    protocol === "TCP" &&
                    localAddress?.endsWith(`:${port}`) &&
                    state === "LISTENING"
                );
            })
            .map((parts) => parts[4]),
    );
}

function findUnixPids(port) {
    try {
        const output = run("lsof", ["-ti", `tcp:${port}`]);
        const pids = output.split(/\s+/);

        if (pids.length > 0) {
            return unique(pids);
        }
    } catch {
        // Fallback to fuser below.
    }

    try {
        const output = run("fuser", ["-n", "tcp", String(port)]);

        return unique(output.split(/\s+/));
    } catch {
        return [];
    }
}

function findPidsByPort(port) {
    return process.platform === "win32"
        ? findWindowsPids(port)
        : findUnixPids(port);
}

function killPid(pid) {
    if (process.platform === "win32") {
        run("taskkill", ["/PID", String(pid), "/T", "/F"]);
        return;
    }

    try {
        process.kill(Number(pid), "SIGTERM");
    } catch {
        return;
    }
}

function killPorts(ports) {
    for (const port of ports) {
        const pids = findPidsByPort(port);

        if (pids.length === 0) {
            console.log(`[dev-tools] Port ${port} bebas.`);
            continue;
        }

        for (const pid of pids) {
            if (Number(pid) === process.pid) {
                continue;
            }

            try {
                killPid(pid);
                console.log(`[dev-tools] Port ${port}: proses ${pid} dimatikan.`);
            } catch (error) {
                console.warn(
                    `[dev-tools] Port ${port}: gagal mematikan proses ${pid}. ${error.message}`,
                );
            }
        }
    }
}

function cleanViteCache() {
    const viteCachePath = join(rootDir, "node_modules", ".vite");

    if (!existsSync(viteCachePath)) {
        console.log("[dev-tools] Cache Vite tidak ditemukan.");
        return;
    }

    rmSync(viteCachePath, { recursive: true, force: true });
    console.log("[dev-tools] Cache Vite dibersihkan: node_modules/.vite");
}

function showHelp() {
    console.log(`Usage:
  node scripts/dev-tools.mjs kill-ports [ports...]
  node scripts/dev-tools.mjs clean-vite

Examples:
  node scripts/dev-tools.mjs kill-ports 8000 5173
  node scripts/dev-tools.mjs clean-vite`);
}

const [command, ...args] = process.argv.slice(2);

switch (command) {
    case "kill-ports":
        killPorts(parsePorts(args));
        break;
    case "clean-vite":
        cleanViteCache();
        break;
    case "help":
    case "--help":
    case "-h":
    case undefined:
        showHelp();
        break;
    default:
        console.error(`[dev-tools] Command tidak dikenal: ${command}`);
        showHelp();
        process.exitCode = 1;
}
