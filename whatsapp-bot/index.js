require('dotenv').config();
const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const axios = require('axios');

const client = new Client({
    authStrategy: new LocalAuth()
});

const API_URL = 'http://localhost/api/bot';
let API_TOKEN = null;

client.on('qr', (qr) => {
    qrcode.generate(qr, { small: true });
    console.log('QR RECEIVED', qr);
});

client.on('ready', () => {
    console.log('Client is ready!');
});

client.on('message', async msg => {
    if (msg.body === '!ping') {
        msg.reply('pong');
    }
    
    // Aquí irá la lógica de manejo de citas
    // ej: !reserva corte mauricio 2026-03-24 10:00
});

client.initialize();
