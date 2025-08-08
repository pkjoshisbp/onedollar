// login.js
//const fetch = require('node-fetch');
const { machineId } = require('node-machine-id');
const { ipcRenderer } = require('electron');

document.addEventListener('DOMContentLoaded', () => {
  const token = localStorage.getItem('token');
  console.log('token', token);
  if (token) {
      ipcRenderer.send('auth-status', token);
  } else {
      ipcRenderer.send('auth-status', null);
  }
});

document.getElementById('loginButton').addEventListener('click', async (e) => {
  e.preventDefault();
  console.log('click event received');
  const username = document.getElementById('email').value;
  const password = document.getElementById('password').value;

  try {
    const deviceId = await machineId();
    console.log('deviceId',deviceId)
    //const fetch = (await import('node-fetch')).default;
    const response = await fetch('https://motivation.mywebsolutions.co.in:3000/api/auth/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ username, password, deviceId })
    });
    const data = await response.json();
    if (response.ok) {
      localStorage.setItem('token', data.token);
      console.log('Login successful!');
      const token = localStorage.getItem('token');
      console.log('token', token);
    if (token) {
        ipcRenderer.send('auth-status', token);
    } else {
        ipcRenderer.send('auth-status', null);
    }
      window.location.href = 'index.html';
    } else {
      console.log(`Login failed: ${data.message}`);
    }
  } catch (error) {
    console.error('Error logging in:', error);
    alert('Error logging in');
  }
});