const API_BASE = 'http://localhost:8000/api';

class Api {
    static async request(endpoint, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`${API_BASE}${endpoint}`, options);
            const json = await response.json();
            
            if (!response.ok) {
                throw new Error(json.error || 'API Request Failed');
            }
            return json;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    static get(endpoint) { return this.request(endpoint, 'GET'); }
    static post(endpoint, data) { return this.request(endpoint, 'POST', data); }
    static put(endpoint, data) { return this.request(endpoint, 'PUT', data); }
    static delete(endpoint, data) { return this.request(endpoint, 'DELETE', data); }
}

// Global Toast Notification Helper
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded shadow-lg text-white transform transition duration-500 hover:scale-105 z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}
