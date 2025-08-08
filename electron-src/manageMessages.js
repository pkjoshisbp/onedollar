document.addEventListener('DOMContentLoaded', async () => {
    await loadCategories();

    document.getElementById('categorySelect').addEventListener('change', async () => {
        const categoryId = document.getElementById('categorySelect').value;
        if (categoryId) {
            await loadMessagesForCategory(categoryId);
        }
    });

    document.getElementById('addMessagesButton').addEventListener('click', addMessages);

    // Add the event listener for the addCategoryButton
    document.getElementById('addCategoryButton').addEventListener('click', addCategory);
});

async function loadCategories() {
    try {
        const response = await fetch(`${apiUrl}/category`);
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        const categories = await response.json();
        const select = document.getElementById('categorySelect');
        select.innerHTML = `<option value="">Select Category</option>` + categories.map(cat => `<option value="${cat._id}">${cat.category}</option>`).join('');
    } catch (error) {
        console.error('Failed to load categories:', error);
    }
}

async function loadMessagesForCategory(categoryId) {
    console.log('api url from load msg from category',(`${apiUrl}/motivationMessage/category/${categoryId}`))
    try {
        const response = await fetch(`${apiUrl}/motivationMessage/category/${categoryId}`);
        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        
        const data = await response.json();
        console.log('API response data:', data);
        const messagesTextarea = document.getElementById('messageInput');
        console.log('messageTextarea',messagesTextarea);
        if (Array.isArray(data) && data.length > 0) {
            // Combine all messages into one string with $$ separator
            const allMessages = data.flatMap(msg => msg.messages).join('\n$$');
            console.log('allMessages',allMessages);
            messagesTextarea.value = allMessages;
        } else {
            messagesTextarea.value = '';
        }
    } catch (error) {
        console.error('Failed to load messages:', error);
    }
}

async function addMessages() {
    const categoryId = document.getElementById('categorySelect').value;
    const messages = document.getElementById('messageInput').value;

    if (!categoryId || messages.length === 0) {
        alert('Please select a category and enter messages.');
        return;
    }

    const userId = '66433ef98b6cbfb5582202d8'; // Replace with actual user ID

    const requestBody = {
        userId,
        categoryId,
        messages
    };

    try {
        const response = await fetch(`${apiUrl}/motivationMessage`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(requestBody)
        });

        if (!response.ok) throw new Error(`Error: ${response.statusText}`);
        alert('Messages added successfully');
    } catch (error) {
        console.error('Failed to add messages:', error);
    }
}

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
