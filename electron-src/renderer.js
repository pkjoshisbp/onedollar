const apiUrl = 'https://motivation.mywebsolutions.co.in:3000/api';
const userId = '66433ef98b6cbfb5582202d8';

document.addEventListener('DOMContentLoaded', () => {
    const token = window.electron.localStorage.getItem('token');
    console.log('token', token);
    if (token) {
        window.electron.ipcRenderer.send('authStatus', token);
    } else {
        window.electron.ipcRenderer.send('authStatus', null);
    }
});

// Function to add a category
async function addCategory() {
    const categoryName = document.getElementById('categoryName').value;
    try {
        const response = await fetch(`${apiUrl}/category`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ category: categoryName })
        });
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        const data = await response.json();
        console.log(data);
        loadCategories(); // Reload categories after adding
    } catch (error) {
        console.error('Failed to add category:', error);
    }
}

// Function to load categories into the select dropdown
async function loadCategories() {
    try {
        const response = await fetch(`${apiUrl}/category`);
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        const categories = await response.json();
        const select = document.getElementById('categorySelect');
        select.innerHTML = categories.map(cat => `<option value="${cat._id}">${cat.category}</option>`).join('');
    } catch (error) {
        console.error('Failed to load categories:', error);
    }
}

// Function to start message display
function startMessageDisplay() {
    console.log('Start Display Button Clicked method called start display');
    const categoryId = document.getElementById('categorySelect').value;
    console.log('Selected Category ID:', categoryId);
    if (!categoryId) {
        alert('Please select a category to start the message display.');
        return;
    }
    const settings = JSON.parse(window.electron.localStorage.getItem('userSettings')) || {};
    window.electron.ipcRenderer.send('start-display', { categoryId, settings });
}

// Function to stop message display
function stopMessageDisplay() {
    window.electron.ipcRenderer.send('stop-display');
}

// Function to add messages
async function addMessages() {
    const categoryId = document.getElementById('categorySelect').value;
    const rawMessages = document.getElementById('messageInput').value;
    try {
        const response = await fetch(`${apiUrl}/motivationMessage`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ userId, categoryId, messages: rawMessages }) // Send raw messages
        });
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        const data = await response.json();
        console.log(data);
    } catch (error) {
        console.error('Failed to add messages:', error);
    }
}

document.addEventListener('DOMContentLoaded', async () => {
    console.log('DOM fully loaded and parsed');
    await loadCategories();

    const startDisplayButton = document.getElementById('startDisplayButton');
    const stopDisplayButton = document.getElementById('stopDisplayButton');

    if (startDisplayButton) {
        startDisplayButton.addEventListener('click', () => {
            console.log('Start Display Button Clicked');
            startMessageDisplay();
        });
    } else {
        console.error('startDisplayButton not found');
    }

    if (stopDisplayButton) {
        stopDisplayButton.addEventListener('click', () => {
            console.log('Stop Display Button Clicked');
            stopMessageDisplay();
        });
    } else {
        console.error('stopDisplayButton not found');
    }
});
