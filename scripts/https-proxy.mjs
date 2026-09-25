// Proxy HTTPS sederhana untuk membuka aplikasi dari HP di jaringan lokal.
// Kamera browser HP hanya boleh dipakai lewat HTTPS, sedangkan `php artisan serve` hanya HTTP.
//
// Pakai:  node scripts/https-proxy.mjs
// Lalu buka di HP:  https://<IP-komputer>:8443
//
// Sertifikat buatan sendiri ada di storage/app/https (tidak ikut git), jadi HP akan
// menampilkan peringatan sekali - pilih "Lanjutkan".

import fs from 'node:fs';
import http from 'node:http';
import https from 'node:https';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const PORT = Number(process.env.HTTPS_PORT || 8443);
const TARGET_HOST = '127.0.0.1';
const TARGET_PORT = Number(process.env.APP_PORT || 8000);

const tls = {
    key: fs.readFileSync(path.join(root, 'storage/app/https/key.pem')),
    cert: fs.readFileSync(path.join(root, 'storage/app/https/cert.pem')),
};

const server = https.createServer(tls, (req, res) => {
    const upstream = http.request({
        host: TARGET_HOST,
        port: TARGET_PORT,
        method: req.method,
        path: req.url,
        headers: {
            ...req.headers,
            // Laravel memakai header ini (lewat trustProxies) untuk membuat URL https yang benar
            'x-forwarded-proto': 'https',
            'x-forwarded-host': req.headers.host ?? '',
            'x-forwarded-port': String(PORT),
            'x-forwarded-for': req.socket.remoteAddress ?? '',
        },
    }, (up) => {
        res.writeHead(up.statusCode ?? 502, up.headers);
        up.pipe(res);
    });

    upstream.on('error', () => {
        if (!res.headersSent) res.writeHead(502, { 'content-type': 'text/plain; charset=utf-8' });
        res.end(`Server aplikasi belum jalan di http://${TARGET_HOST}:${TARGET_PORT}. Jalankan dulu: php artisan serve`);
    });

    req.pipe(upstream);
});

server.listen(PORT, '0.0.0.0', () => {
    const ips = Object.values(os.networkInterfaces()).flat()
        .filter((i) => i && i.family === 'IPv4' && !i.internal && !i.address.startsWith('169.254.'))
        .map((i) => i.address);
    console.log(`HTTPS proxy aktif -> http://${TARGET_HOST}:${TARGET_PORT}`);
    for (const ip of ips) console.log(`  Buka di HP: https://${ip}:${PORT}`);
});
