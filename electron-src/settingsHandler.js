// Function to save settings to localStorage and apply changes immediately
function saveSettings() {
    const settings = {
        fontsize: parseInt(document.getElementById('fontsize').value, 10),
        fontcolor: document.getElementById('fontcolor').value,
        bgcolor: document.getElementById('bgcolor').value,
        interval: parseInt(document.getElementById('interval').value, 10),
        duration: parseInt(document.getElementById('duration').value, 10)
    };

    // Save to local storage
    localStorage.setItem('userSettings', JSON.stringify(settings));

    // Apply changes immediately to the message container
    const messageContainer = document.getElementById('messageContainer');
    if (messageContainer) {
        messageContainer.style.fontSize = settings.fontsize + 'px';
        messageContainer.style.color = settings.fontcolor;
        messageContainer.style.backgroundColor = settings.bgcolor;
    }
}

// Attach event listeners to save settings whenever they change
document.getElementById('fontsize').addEventListener('change', saveSettings);
document.getElementById('fontcolor').addEventListener('change', saveSettings);
document.getElementById('bgcolor').addEventListener('change', saveSettings);
document.getElementById('interval').addEventListener('change', saveSettings);
document.getElementById('duration').addEventListener('change', saveSettings);

document.addEventListener('DOMContentLoaded', () => {
    const savedSettings = JSON.parse(localStorage.getItem('userSettings'));
    if (savedSettings) {
        document.getElementById('fontsize').value = savedSettings.fontsize;
        document.getElementById('fontcolor').value = savedSettings.fontcolor;
        document.getElementById('bgcolor').value = savedSettings.bgcolor;
        document.getElementById('interval').value = savedSettings.interval;
        document.getElementById('duration').value = savedSettings.duration;
    }
});
