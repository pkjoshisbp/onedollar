const { app, BrowserWindow, ipcMain, Menu } = require('electron');
const path = require('path');
const fs = require('fs');

let mainWindow;
let loginWindow;
let messageWindow;
let currentIndex = 0;
let messages = [];
let messageTimeout;

const apiUrl = 'https://motivation.mywebsolutions.co.in:3000/api';

function createWindow() {
    mainWindow = new BrowserWindow({
        width: 800,
        height: 600,
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
            preload: path.join(__dirname, 'preload.js')
        }
    });

    const menuTemplate = [
        {
            label: 'File',
            submenu: [
                {
                    label: 'Manage Messages',
                    click() { openManageMessages(); }
                },
                { type: 'separator' },
                {
                    label: 'Exit',
                    click() { app.quit(); }
                }
            ]
        }
    ];

    const menu = Menu.buildFromTemplate(menuTemplate);
    Menu.setApplicationMenu(menu);

    mainWindow.loadFile('src/index.html');
    /*  if (process.env.NODE_ENV !== 'production') {
    mainWindow.webContents.openDevTools();
    }  */

    mainWindow.on('closed', () => {
        mainWindow = null;
    });
}

function createMessageWindow() {
    messageWindow = new BrowserWindow({
        width: 800,
        height: 200,
        frame: false,
        transparent: true,
        alwaysOnTop: true,
        skipTaskbar: true,
        focusable: false,
        webPreferences: {
            nodeIntegration: true,
            contextIsolation: false
        }
    });

    messageWindow.loadFile('src/messageDisplay.html');
    messageWindow.hide(); // Hide initially

    messageWindow.on('closed', () => {
        messageWindow = null;
    });

    return messageWindow;
}

function openManageMessages() {
    let manageWindow = new BrowserWindow({
        width: 800,
        height: 600,
        webPreferences: {
            nodeIntegration: true,
            contextIsolation: false
        }
    });
    manageWindow.loadFile('src/manageMessages.html');
   // manageWindow.webContents.openDevTools();
}

async function loadMessagesFromBackend(categoryId, settings) {
    console.log('Received Category ID in loadMessagesFromBackend:', categoryId);
    console.log(`${apiUrl}/motivationMessage/category/${categoryId}`);
    try {
        const fetch = (await import('node-fetch')).default;
        const response = await fetch(`${apiUrl}/motivationMessage/category/${categoryId}`);
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        const data = await response.json();
        console.log('API response data:', data);
        if (Array.isArray(data)) {
            messages = data.flatMap(msg => msg.messages);
            currentIndex = 0; // Reset the message index
            displayNextMessage(settings);
        } else {
            console.error('Invalid data format or empty messages array');
            messages = []; // Ensure messages is an empty array if the response is invalid
        }
    } catch (error) {
        console.error('Failed to load messages:', error);
        messages = []; // Ensure messages is an empty array if there's an error
    }
}

function displayNextMessage(settings) {
    console.log('settings', settings);
    if (!Array.isArray(messages) || messages.length === 0) {
        console.error('No messages to display');
        return;
    }
    if (currentIndex >= messages.length) {
        currentIndex = 0;
    }
    if (messages[currentIndex]) {
        if (!messageWindow) {
            return; // If messageWindow is closed, stop the function
        }

        const duration = settings.duration || 5000;
        const interval = settings.interval || 1000;

        messageWindow.showInactive(); // Show window without focusing it
        const messageContainer = messageWindow.webContents;
        messageContainer.send('displayMessage', messages[currentIndex], settings);

        messageTimeout = setTimeout(() => {
            messageContainer.send('clearMessage');
            messageWindow.hide();
            currentIndex++;
            messageTimeout = setTimeout(() => displayNextMessage(settings), interval);
        }, duration);
    }
}

ipcMain.on('start-display', async (event, data) => {
    const { categoryId, settings } = data;
    console.log('Received Category ID in start-display:', categoryId); 
    console.log('Start Display Button Clicked method called start display');
    if (!messageWindow) {
        messageWindow = createMessageWindow();
    }
    await loadMessagesFromBackend(categoryId, settings);
});

ipcMain.on('stop-display', () => {
    if (messageWindow) {
        clearTimeout(messageTimeout); // Clear the timeout
        messageWindow.close();
        messageWindow = null;
    }
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});

app.on('activate', () => {
    if (!mainWindow) {
        createWindow();
    }
});

ipcMain.on('show-message-window', () => {
    if (messageWindow) messageWindow.show();
});

ipcMain.on('hide-message-window', () => {
    if (messageWindow) messageWindow.hide();
});

ipcMain.on('authenticated', () => {
    if (loginWindow) {
        loginWindow.close();
        loginWindow = null;
    }
    createWindow();
});

function createLoginWindow() {
    loginWindow = new BrowserWindow({
        width: 500,
        height: 600,
        webPreferences: {
            nodeIntegration: true,
            contextIsolation: false
        }
    });

    loginWindow.loadFile('src/login.html');

    loginWindow.on('closed', () => {
        loginWindow = null;
    });
}

app.on('ready', () => {
    // Check for token before creating windows
    const tokenPath = path.join(app.getPath('userData'), 'token.json');
    if (fs.existsSync(tokenPath)) {
        const token = JSON.parse(fs.readFileSync(tokenPath));
        if (token) {
            createWindow();
        } else {
            createLoginWindow();
        }
    } else {
        createLoginWindow();
    }

    ipcMain.on('auth-status', (event, token) => {
        console.log('auth-status received token:', token);
        if (token) {
            if (loginWindow) {
                loginWindow.close();
                loginWindow = null;
            }
            fs.writeFileSync(tokenPath, JSON.stringify(token));
            createWindow();
        }
    });
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});

app.on('activate', () => {
    if (!mainWindow) {
        createWindow();
    }
});
