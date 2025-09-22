import { supabase, realtimeManager, supabaseUtils } from '../supabase.js'

/**
 * Realtime Users Component
 * Demonstrates realtime user management with Supabase
 */
export class RealtimeUsers {
    constructor(containerId) {
        this.container = document.getElementById(containerId)
        this.users = []
        this.init()
    }

    init() {
        this.setupEventListeners()
        this.subscribeToUserChanges()
        this.loadUsers()
    }

    setupEventListeners() {
        // Listen for realtime user changes
        realtimeManager.subscribeToTable('users', (payload) => {
            this.handleUserChange(payload)
        })

        // Listen for user role changes
        realtimeManager.subscribeToTable('user_roles', (payload) => {
            this.handleUserRoleChange(payload)
        })
    }

    async loadUsers() {
        try {
            const response = await fetch('/api/users')
            const data = await response.json()
            this.users = data.data || data
            this.renderUsers()
        } catch (error) {
            console.error('Error loading users:', error)
            this.showError('Failed to load users')
        }
    }

    handleUserChange(payload) {
        const formattedPayload = supabaseUtils.formatPayload(payload)
        
        switch (formattedPayload.event) {
            case 'INSERT':
                this.addUser(formattedPayload.record)
                break
            case 'UPDATE':
                this.updateUser(formattedPayload.record)
                break
            case 'DELETE':
                this.removeUser(formattedPayload.record.id)
                break
        }
    }

    handleUserRoleChange(payload) {
        const formattedPayload = supabaseUtils.formatPayload(payload)
        
        // Reload users to get updated role information
        this.loadUsers()
    }

    addUser(user) {
        this.users.unshift(user)
        this.renderUsers()
        this.showNotification(`New user added: ${user.name}`)
    }

    updateUser(updatedUser) {
        const index = this.users.findIndex(user => user.id === updatedUser.id)
        if (index !== -1) {
            this.users[index] = updatedUser
            this.renderUsers()
            this.showNotification(`User updated: ${updatedUser.name}`)
        }
    }

    removeUser(userId) {
        this.users = this.users.filter(user => user.id !== userId)
        this.renderUsers()
        this.showNotification('User removed')
    }

    renderUsers() {
        if (!this.container) return

        this.container.innerHTML = `
            <div class="realtime-users">
                <h3>Users (Realtime)</h3>
                <div class="users-list">
                    ${this.users.map(user => this.renderUserCard(user)).join('')}
                </div>
                <div class="connection-status">
                    Status: <span id="connection-status">${realtimeManager.getConnectionStatus()}</span>
                </div>
            </div>
        `

        this.updateConnectionStatus()
    }

    renderUserCard(user) {
        const roles = user.roles ? user.roles.map(role => role.name).join(', ') : 'No roles'
        const statusClass = user.is_active ? 'active' : 'inactive'
        
        return `
            <div class="user-card ${statusClass}" data-user-id="${user.id}">
                <div class="user-avatar">
                    ${user.avatar_url ? 
                        `<img src="${user.avatar_url}" alt="${user.name}" />` : 
                        `<div class="avatar-placeholder">${user.name.charAt(0).toUpperCase()}</div>`
                    }
                </div>
                <div class="user-info">
                    <h4>${user.name}</h4>
                    <p class="email">${user.email}</p>
                    <p class="roles">Roles: ${roles}</p>
                    <p class="status">Status: ${user.is_active ? 'Active' : 'Inactive'}</p>
                    ${user.last_login_at ? `<p class="last-login">Last login: ${new Date(user.last_login_at).toLocaleString()}</p>` : ''}
                </div>
                <div class="user-actions">
                    <button onclick="realtimeUsers.editUser(${user.id})" class="btn-edit">Edit</button>
                    <button onclick="realtimeUsers.toggleUserStatus(${user.id})" class="btn-toggle">
                        ${user.is_active ? 'Deactivate' : 'Activate'}
                    </button>
                </div>
            </div>
        `
    }

    updateConnectionStatus() {
        const statusElement = document.getElementById('connection-status')
        if (statusElement) {
            const status = realtimeManager.getConnectionStatus()
            statusElement.textContent = status
            statusElement.className = status === 'OPEN' ? 'connected' : 'disconnected'
        }
    }

    async editUser(userId) {
        // Implement user editing logic
        console.log('Edit user:', userId)
    }

    async toggleUserStatus(userId) {
        try {
            const user = this.users.find(u => u.id === userId)
            if (!user) return

            const response = await fetch(`/api/users/${userId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    is_active: !user.is_active
                })
            })

            if (response.ok) {
                // The realtime subscription will handle the UI update
                this.showNotification(`User ${user.is_active ? 'deactivated' : 'activated'}`)
            } else {
                throw new Error('Failed to update user status')
            }
        } catch (error) {
            console.error('Error updating user status:', error)
            this.showError('Failed to update user status')
        }
    }

    showNotification(message) {
        // Simple notification system
        const notification = document.createElement('div')
        notification.className = 'notification success'
        notification.textContent = message
        document.body.appendChild(notification)
        
        setTimeout(() => {
            notification.remove()
        }, 3000)
    }

    showError(message) {
        const notification = document.createElement('div')
        notification.className = 'notification error'
        notification.textContent = message
        document.body.appendChild(notification)
        
        setTimeout(() => {
            notification.remove()
        }, 5000)
    }

    destroy() {
        realtimeManager.unsubscribeAll()
    }
}

// CSS for the component
const style = document.createElement('style')
style.textContent = `
    .realtime-users {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .users-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }

    .user-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }

    .user-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .user-card.inactive {
        opacity: 0.6;
        border-color: #ccc;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        margin-bottom: 10px;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;
        background: #007bff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 20px;
    }

    .user-info h4 {
        margin: 0 0 5px 0;
        color: #333;
    }

    .user-info p {
        margin: 5px 0;
        color: #666;
        font-size: 14px;
    }

    .user-actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }

    .user-actions button {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
    }

    .btn-edit {
        background: #007bff;
        color: white;
    }

    .btn-toggle {
        background: #28a745;
        color: white;
    }

    .connection-status {
        margin-top: 20px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 4px;
        font-size: 14px;
    }

    .connected {
        color: #28a745;
        font-weight: bold;
    }

    .disconnected {
        color: #dc3545;
        font-weight: bold;
    }

    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        color: white;
        font-weight: bold;
        z-index: 1000;
        animation: slideIn 0.3s ease;
    }

    .notification.success {
        background: #28a745;
    }

    .notification.error {
        background: #dc3545;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`

document.head.appendChild(style)

// Make it globally available
window.RealtimeUsers = RealtimeUsers
