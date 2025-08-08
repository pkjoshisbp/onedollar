// messageHandler.js
const fs = require('fs');
const path = require('path');
let messages = [];
let currentIndex = 0;
let messageWindow;

function loadMessages(filePath) {
    fs.readFile(filePath, 'utf8', (err, data) => {
        if (err) throw err;
        messages = data.split('\n');
        displayNextMessage();
    });
}

function displayNextMessage() {
    if (currentIndex >= messages.length) currentIndex = 0;
    const messageContainer = document.getElementById('messageContainer');
    messageContainer.textContent = messages[currentIndex];
    currentIndex++;
    setTimeout(displayNextMessage, 5000); // Change as per the user-configured interval
}

document.addEventListener('DOMContentLoaded', () => {
    loadMessages('message.txt'); // This path would come from the main app
});
