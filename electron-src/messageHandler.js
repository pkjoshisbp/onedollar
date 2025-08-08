const { ipcRenderer } = require('electron');

let currentIndex = 0;
let duration = 2000; // Default duration
let interval = 1000; // Default interval

ipcRenderer.on('displayMessage', (event, message, settings) => {
    document.body.style.display = 'flex'; 
    const messageContainer = document.getElementById('messageContainer');
    messageContainer.textContent = message;
    if (settings) {
        messageContainer.style.fontSize = settings.fontsize + 'px';
        messageContainer.style.color = settings.fontcolor;
        messageContainer.style.backgroundColor = settings.bgcolor;
        duration = parseInt(settings.duration, 10) || 2000;
        interval = parseInt(settings.interval, 10) || 1000;
    }

    setTimeout(() => {
        messageContainer.textContent = '';
        ipcRenderer.send('hide-message-window');
        setTimeout(() => {
            ipcRenderer.send('show-message-window');
            currentIndex++;
            ipcRenderer.send('next-message');
        }, interval);
    }, duration);
});

document.addEventListener('DOMContentLoaded', () => {
    const savedSettings = JSON.parse(localStorage.getItem('userSettings'));
    if (savedSettings) {
        const container = document.getElementById('messageContainer');
        container.style.fontSize = savedSettings.fontsize + 'px';
        container.style.color = savedSettings.fontcolor;
        container.style.backgroundColor = savedSettings.bgcolor;
        duration = parseInt(savedSettings.duration, 10);
        interval = parseInt(savedSettings.interval, 10);
    }
    const closeButton = document.getElementById('closeButton');
    closeButton.addEventListener('click', () => {
        const messageContainer = document.getElementById('messageContainer');
        messageContainer.textContent = '';
        ipcRenderer.send('hide-message-window');
    });
});
