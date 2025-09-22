import { createClient } from '@supabase/supabase-js'

// Supabase configuration
const supabaseUrl = import.meta.env.VITE_SUPABASE_URL || 'https://tpchwugotgqzdsgxquoo.supabase.co'
const supabaseAnonKey = import.meta.env.VITE_SUPABASE_ANON_KEY || 'your-anon-key'

// Create Supabase client
export const supabase = createClient(supabaseUrl, supabaseAnonKey)

/**
 * Realtime subscription manager
 */
export class RealtimeManager {
    constructor() {
        this.subscriptions = new Map()
    }

    /**
     * Subscribe to table changes
     */
    subscribeToTable(table, callback, options = {}) {
        const channel = supabase
            .channel(`${table}_changes`)
            .on(
                'postgres_changes',
                {
                    event: options.event || '*',
                    schema: 'public',
                    table: table,
                    ...options.filter
                },
                callback
            )
            .subscribe()

        this.subscriptions.set(`${table}_changes`, channel)
        return channel
    }

    /**
     * Subscribe to specific record changes
     */
    subscribeToRecord(table, recordId, callback, options = {}) {
        const channel = supabase
            .channel(`${table}_${recordId}`)
            .on(
                'postgres_changes',
                {
                    event: options.event || '*',
                    schema: 'public',
                    table: table,
                    filter: `id=eq.${recordId}`
                },
                callback
            )
            .subscribe()

        this.subscriptions.set(`${table}_${recordId}`, channel)
        return channel
    }

    /**
     * Subscribe to user-specific changes
     */
    subscribeToUser(userId, callback, options = {}) {
        const channel = supabase
            .channel(`user_${userId}`)
            .on(
                'postgres_changes',
                {
                    event: options.event || '*',
                    schema: 'public',
                    table: 'users',
                    filter: `id=eq.${userId}`
                },
                callback
            )
            .subscribe()

        this.subscriptions.set(`user_${userId}`, channel)
        return channel
    }

    /**
     * Subscribe to role changes
     */
    subscribeToRoles(callback, options = {}) {
        const channel = supabase
            .channel('roles_changes')
            .on(
                'postgres_changes',
                {
                    event: options.event || '*',
                    schema: 'public',
                    table: 'roles'
                },
                callback
            )
            .subscribe()

        this.subscriptions.set('roles_changes', channel)
        return channel
    }

    /**
     * Subscribe to user roles changes
     */
    subscribeToUserRoles(callback, options = {}) {
        const channel = supabase
            .channel('user_roles_changes')
            .on(
                'postgres_changes',
                {
                    event: options.event || '*',
                    schema: 'public',
                    table: 'user_roles'
                },
                callback
            )
            .subscribe()

        this.subscriptions.set('user_roles_changes', channel)
        return channel
    }

    /**
     * Unsubscribe from a specific channel
     */
    unsubscribe(channelName) {
        const channel = this.subscriptions.get(channelName)
        if (channel) {
            supabase.removeChannel(channel)
            this.subscriptions.delete(channelName)
        }
    }

    /**
     * Unsubscribe from all channels
     */
    unsubscribeAll() {
        this.subscriptions.forEach((channel, name) => {
            supabase.removeChannel(channel)
        })
        this.subscriptions.clear()
    }

    /**
     * Get connection status
     */
    getConnectionStatus() {
        return supabase.realtime.getConnectionStatus()
    }
}

// Create global instance
export const realtimeManager = new RealtimeManager()

/**
 * Utility functions for common operations
 */
export const supabaseUtils = {
    /**
     * Handle realtime errors
     */
    handleRealtimeError(error) {
        console.error('Realtime error:', error)
        // You can add custom error handling here
    },

    /**
     * Format realtime payload
     */
    formatPayload(payload) {
        return {
            event: payload.eventType,
            table: payload.table,
            record: payload.new || payload.old,
            oldRecord: payload.old,
            newRecord: payload.new
        }
    },

    /**
     * Check if user is authenticated
     */
    async isAuthenticated() {
        const { data: { user } } = await supabase.auth.getUser()
        return !!user
    },

    /**
     * Get current user
     */
    async getCurrentUser() {
        const { data: { user } } = await supabase.auth.getUser()
        return user
    }
}

// Export default
export default supabase
