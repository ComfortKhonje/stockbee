import { supabase, realtimeManager, supabaseUtils } from '../supabase.js'
import { gsap } from 'gsap'

/**
 * Realtime Stock Prices Component
 * Demonstrates realtime stock price updates with GSAP animations
 */
export class RealtimeStockPrices {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId)
        this.options = {
            autoRefresh: true,
            refreshInterval: 5000, // 5 seconds
            animationDuration: 0.8,
            maxStocks: 50,
            showVolume: true,
            showChange: true,
            ...options
        }
        this.stocks = []
        this.subscriptions = []
        this.refreshTimer = null
        this.init()
    }

    init() {
        this.setupEventListeners()
        this.subscribeToStockChanges()
        this.loadStocks()
        
        if (this.options.autoRefresh) {
            this.startAutoRefresh()
        }
    }

    setupEventListeners() {
        // Listen for realtime stock price changes
        const stockSubscription = realtimeManager.subscribeToTable('stock_prices', (payload) => {
            this.handleStockChange(payload)
        })
        this.subscriptions.push(stockSubscription)
    }

    subscribeToStockChanges() {
        // Subscribe to all stock price changes
        realtimeManager.subscribeToTable('stock_prices', (payload) => {
            this.handleStockChange(payload)
        })
    }

    async loadStocks() {
        try {
            const response = await fetch('/api/stocks?per_page=' + this.options.maxStocks)
            const data = await response.json()
            this.stocks = data.data || data
            this.renderStocks()
        } catch (error) {
            console.error('Error loading stocks:', error)
            this.showError('Failed to load stock prices')
        }
    }

    handleStockChange(payload) {
        const formattedPayload = supabaseUtils.formatPayload(payload)
        
        switch (formattedPayload.event) {
            case 'INSERT':
                this.addStock(formattedPayload.record)
                break
            case 'UPDATE':
                this.updateStock(formattedPayload.record)
                break
            case 'DELETE':
                this.removeStock(formattedPayload.record.id)
                break
        }
    }

    addStock(stock) {
        this.stocks.unshift(stock)
        this.renderStocks()
        this.showNotification(`New stock added: ${stock.symbol}`)
    }

    updateStock(updatedStock) {
        const index = this.stocks.findIndex(stock => stock.id === updatedStock.id)
        if (index !== -1) {
            const oldStock = this.stocks[index]
            this.stocks[index] = updatedStock
            
            // Animate price change
            this.animatePriceChange(index, oldStock, updatedStock)
            this.showNotification(`${updatedStock.symbol} updated: $${updatedStock.price}`)
        }
    }

    removeStock(stockId) {
        this.stocks = this.stocks.filter(stock => stock.id !== stockId)
        this.renderStocks()
        this.showNotification('Stock removed')
    }

    animatePriceChange(index, oldStock, newStock) {
        const stockElement = this.container.querySelector(`[data-stock-id="${newStock.id}"]`)
        if (!stockElement) return

        const priceElement = stockElement.querySelector('.stock-price')
        const changeElement = stockElement.querySelector('.stock-change')
        const changePercentElement = stockElement.querySelector('.stock-change-percent')
        const volumeElement = stockElement.querySelector('.stock-volume')

        // Determine change direction
        const changeDirection = newStock.change > 0 ? 'up' : newStock.change < 0 ? 'down' : 'neutral'
        
        // Create a temporary element for the animation
        const tempElement = document.createElement('div')
        tempElement.className = `price-change-indicator ${changeDirection}`
        tempElement.textContent = newStock.change > 0 ? '↗' : newStock.change < 0 ? '↘' : '→'
        tempElement.style.cssText = `
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            font-weight: bold;
            color: ${changeDirection === 'up' ? '#10b981' : changeDirection === 'down' ? '#ef4444' : '#6b7280'};
            z-index: 10;
            pointer-events: none;
        `
        stockElement.style.position = 'relative'
        stockElement.appendChild(tempElement)

        // Animate the temporary indicator
        gsap.fromTo(tempElement, 
            { 
                opacity: 0, 
                scale: 0.5, 
                y: -20 
            }, 
            { 
                opacity: 1, 
                scale: 1.2, 
                y: -30, 
                duration: 0.3,
                ease: 'back.out(1.7)'
            }
        )

        // Animate price change with color flash
        gsap.to(priceElement, {
            backgroundColor: changeDirection === 'up' ? '#dcfce7' : changeDirection === 'down' ? '#fef2f2' : '#f3f4f6',
            duration: 0.2,
            ease: 'power2.out',
            onComplete: () => {
                gsap.to(priceElement, {
                    backgroundColor: 'transparent',
                    duration: 0.6,
                    ease: 'power2.out'
                })
            }
        })

        // Update values with animation
        gsap.fromTo(priceElement, 
            { scale: 1 }, 
            { 
                scale: 1.1, 
                duration: 0.2, 
                ease: 'power2.out',
                yoyo: true,
                repeat: 1
            }
        )

        // Animate change indicators
        if (changeElement) {
            changeElement.textContent = this.formatChange(newStock.change)
            changeElement.className = `stock-change ${changeDirection}`
            gsap.fromTo(changeElement,
                { opacity: 0, x: -10 },
                { opacity: 1, x: 0, duration: 0.3, delay: 0.1 }
            )
        }

        if (changePercentElement) {
            changePercentElement.textContent = this.formatChangePercent(newStock.change_percent)
            changePercentElement.className = `stock-change-percent ${changeDirection}`
            gsap.fromTo(changePercentElement,
                { opacity: 0, x: -10 },
                { opacity: 1, x: 0, duration: 0.3, delay: 0.2 }
            )
        }

        // Update volume with animation
        if (volumeElement && newStock.volume !== oldStock.volume) {
            gsap.fromTo(volumeElement,
                { opacity: 0.5 },
                { opacity: 1, duration: 0.5 }
            )
            volumeElement.textContent = this.formatVolume(newStock.volume)
        }

        // Remove temporary indicator after animation
        gsap.to(tempElement, {
            opacity: 0,
            scale: 0.5,
            y: -40,
            duration: 0.3,
            delay: 0.5,
            ease: 'back.in(1.7)',
            onComplete: () => {
                tempElement.remove()
            }
        })

        // Update the stock card class for styling
        stockElement.className = `stock-card ${changeDirection}`
    }

    renderStocks() {
        if (!this.container) return

        this.container.innerHTML = `
            <div class="realtime-stocks">
                <div class="stocks-header">
                    <h3>Live Stock Prices</h3>
                    <div class="stocks-controls">
                        <button onclick="realtimeStocks.refreshStocks()" class="btn-refresh">
                            🔄 Refresh
                        </button>
                        <span class="connection-status">
                            Status: <span id="stock-connection-status">${realtimeManager.getConnectionStatus()}</span>
                        </span>
                    </div>
                </div>
                <div class="stocks-grid">
                    ${this.stocks.map((stock, index) => this.renderStockCard(stock, index)).join('')}
                </div>
                <div class="market-summary" id="market-summary">
                    Loading market summary...
                </div>
            </div>
        `

        this.updateConnectionStatus()
        this.loadMarketSummary()
    }

    renderStockCard(stock, index) {
        const changeDirection = stock.change > 0 ? 'up' : stock.change < 0 ? 'down' : 'neutral'
        const changeIcon = stock.change > 0 ? '📈' : stock.change < 0 ? '📉' : '➡️'
        
        return `
            <div class="stock-card ${changeDirection}" data-stock-id="${stock.id}" style="animation-delay: ${index * 0.05}s">
                <div class="stock-header">
                    <div class="stock-symbol">
                        <span class="symbol">${stock.symbol}</span>
                        <span class="change-icon">${changeIcon}</span>
                    </div>
                    <div class="stock-name">${stock.name}</div>
                </div>
                
                <div class="stock-price">$${parseFloat(stock.price).toFixed(2)}</div>
                
                <div class="stock-metrics">
                    <div class="stock-change ${changeDirection}">
                        ${this.formatChange(stock.change)}
                    </div>
                    <div class="stock-change-percent ${changeDirection}">
                        ${this.formatChangePercent(stock.change_percent)}
                    </div>
                </div>
                
                ${this.options.showVolume ? `
                    <div class="stock-volume">
                        Vol: ${this.formatVolume(stock.volume)}
                    </div>
                ` : ''}
                
                <div class="stock-footer">
                    <div class="last-updated">
                        ${this.formatLastUpdated(stock.last_updated)}
                    </div>
                </div>
            </div>
        `
    }

    formatChange(change) {
        const sign = change >= 0 ? '+' : ''
        return `${sign}$${Math.abs(change).toFixed(2)}`
    }

    formatChangePercent(changePercent) {
        const sign = changePercent >= 0 ? '+' : ''
        return `${sign}${changePercent.toFixed(2)}%`
    }

    formatVolume(volume) {
        if (volume >= 1000000) {
            return (volume / 1000000).toFixed(1) + 'M'
        } else if (volume >= 1000) {
            return (volume / 1000).toFixed(1) + 'K'
        }
        return volume.toString()
    }

    formatLastUpdated(lastUpdated) {
        const date = new Date(lastUpdated)
        const now = new Date()
        const diffMs = now - date
        const diffMins = Math.floor(diffMs / 60000)
        
        if (diffMins < 1) return 'Just now'
        if (diffMins < 60) return `${diffMins}m ago`
        if (diffMins < 1440) return `${Math.floor(diffMins / 60)}h ago`
        return date.toLocaleDateString()
    }

    async loadMarketSummary() {
        try {
            const response = await fetch('/api/stocks/summary')
            const summary = await response.json()
            
            const summaryElement = document.getElementById('market-summary')
            if (summaryElement) {
                summaryElement.innerHTML = `
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Total Stocks</span>
                            <span class="summary-value">${summary.total_stocks}</span>
                        </div>
                        <div class="summary-item gainers">
                            <span class="summary-label">Gainers</span>
                            <span class="summary-value">${summary.gainers}</span>
                        </div>
                        <div class="summary-item losers">
                            <span class="summary-label">Losers</span>
                            <span class="summary-value">${summary.losers}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total Volume</span>
                            <span class="summary-value">${this.formatVolume(summary.total_volume)}</span>
                        </div>
                    </div>
                `
            }
        } catch (error) {
            console.error('Error loading market summary:', error)
        }
    }

    updateConnectionStatus() {
        const statusElement = document.getElementById('stock-connection-status')
        if (statusElement) {
            const status = realtimeManager.getConnectionStatus()
            statusElement.textContent = status
            statusElement.className = status === 'OPEN' ? 'connected' : 'disconnected'
        }
    }

    async refreshStocks() {
        await this.loadStocks()
        this.showNotification('Stock prices refreshed')
    }

    startAutoRefresh() {
        this.refreshTimer = setInterval(() => {
            this.loadStocks()
        }, this.options.refreshInterval)
    }

    stopAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer)
            this.refreshTimer = null
        }
    }

    showNotification(message) {
        const notification = document.createElement('div')
        notification.className = 'notification success'
        notification.textContent = message
        document.body.appendChild(notification)
        
        gsap.fromTo(notification, 
            { opacity: 0, y: -50 },
            { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out' }
        )
        
        setTimeout(() => {
            gsap.to(notification, {
                opacity: 0,
                y: -50,
                duration: 0.3,
                ease: 'power2.in',
                onComplete: () => notification.remove()
            })
        }, 3000)
    }

    showError(message) {
        const notification = document.createElement('div')
        notification.className = 'notification error'
        notification.textContent = message
        document.body.appendChild(notification)
        
        gsap.fromTo(notification, 
            { opacity: 0, y: -50 },
            { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out' }
        )
        
        setTimeout(() => {
            gsap.to(notification, {
                opacity: 0,
                y: -50,
                duration: 0.3,
                ease: 'power2.in',
                onComplete: () => notification.remove()
            })
        }, 5000)
    }

    destroy() {
        this.stopAutoRefresh()
        this.subscriptions.forEach(sub => {
            realtimeManager.unsubscribe(sub)
        })
        this.subscriptions = []
    }
}

// CSS for the component
const style = document.createElement('style')
style.textContent = `
    .realtime-stocks {
        padding: 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .stocks-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e5e7eb;
    }

    .stocks-header h3 {
        margin: 0;
        color: #1f2937;
        font-size: 24px;
        font-weight: bold;
    }

    .stocks-controls {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .btn-refresh {
        background: #3b82f6;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.2s;
    }

    .btn-refresh:hover {
        background: #2563eb;
    }

    .connection-status {
        font-size: 14px;
        color: #6b7280;
    }

    .connected {
        color: #10b981;
        font-weight: bold;
    }

    .disconnected {
        color: #ef4444;
        font-weight: bold;
    }

    .stocks-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stock-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        border-left: 4px solid #e5e7eb;
        animation: slideInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .stock-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .stock-card.up {
        border-left-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
    }

    .stock-card.down {
        border-left-color: #ef4444;
        background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
    }

    .stock-card.neutral {
        border-left-color: #6b7280;
    }

    .stock-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stock-symbol {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .symbol {
        font-weight: bold;
        font-size: 18px;
        color: #1f2937;
    }

    .change-icon {
        font-size: 16px;
    }

    .stock-name {
        font-size: 12px;
        color: #6b7280;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .stock-price {
        font-size: 28px;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }

    .stock-metrics {
        display: flex;
        gap: 15px;
        margin-bottom: 10px;
    }

    .stock-change, .stock-change-percent {
        font-weight: 600;
        font-size: 14px;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .stock-change.up, .stock-change-percent.up {
        color: #10b981;
        background: #dcfce7;
    }

    .stock-change.down, .stock-change-percent.down {
        color: #ef4444;
        background: #fef2f2;
    }

    .stock-change.neutral, .stock-change-percent.neutral {
        color: #6b7280;
        background: #f3f4f6;
    }

    .stock-volume {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .stock-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11px;
        color: #9ca3af;
    }

    .market-summary {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
    }

    .summary-item {
        text-align: center;
        padding: 15px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .summary-label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .summary-value {
        display: block;
        font-size: 20px;
        font-weight: bold;
        color: #1f2937;
    }

    .summary-item.gainers .summary-value {
        color: #10b981;
    }

    .summary-item.losers .summary-value {
        color: #ef4444;
    }

    @keyframes slideInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .notification.success {
        background: #10b981;
    }

    .notification.error {
        background: #ef4444;
    }

    @media (max-width: 768px) {
        .stocks-grid {
            grid-template-columns: 1fr;
        }
        
        .stocks-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
        
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
`

document.head.appendChild(style)

// Make it globally available
window.RealtimeStockPrices = RealtimeStockPrices
