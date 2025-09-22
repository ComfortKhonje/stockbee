import Alpine from 'alpinejs'
import { gsap } from 'gsap'
import { supabase, realtimeManager, supabaseUtils } from './supabase.js'
import { RealtimeUsers } from './components/RealtimeUsers.js'
import { RealtimeStockPrices } from './components/RealtimeStockPrices.js'

window.Alpine = Alpine
Alpine.start()

// Make Supabase utilities globally available
window.supabase = supabase
window.realtimeManager = realtimeManager
window.supabaseUtils = supabaseUtils
window.RealtimeUsers = RealtimeUsers
window.RealtimeStockPrices = RealtimeStockPrices

// Enhanced price change animation function
export function animatePriceChange(selector, direction = 'up') {
  const element = typeof selector === 'string' ? document.querySelector(selector) : selector
  if (!element) return

  const color = direction === 'up' ? '#10b981' : direction === 'down' ? '#ef4444' : '#6b7280'
  
  gsap.fromTo(element, 
    { 
      y: -10, 
      opacity: 0, 
      backgroundColor: color + '20',
      scale: 0.95
    }, 
    { 
      y: 0, 
      opacity: 1, 
      backgroundColor: 'transparent',
      scale: 1,
      duration: 0.6, 
      ease: 'power2.out' 
    }
  )
}

// Initialize realtime components when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
  // Initialize realtime users if container exists
  const usersContainer = document.getElementById('realtime-users')
  if (usersContainer) {
    window.realtimeUsers = new RealtimeUsers('realtime-users')
  }

  // Initialize realtime stock prices if container exists
  const stocksContainer = document.getElementById('realtime-stocks')
  if (stocksContainer) {
    window.realtimeStocks = new RealtimeStockPrices('realtime-stocks', {
      autoRefresh: true,
      refreshInterval: 10000, // 10 seconds
      maxStocks: 20,
      showVolume: true,
      showChange: true
    })
  }

  // Initialize stock prices with Alpine.js data
  const stockPricesContainer = document.getElementById('stock-prices')
  if (stockPricesContainer) {
    // Set up Alpine.js data for stock prices
    window.stockPricesData = {
      stocks: [],
      loading: true,
      connectionStatus: 'disconnected',
      
      async init() {
        await this.loadStocks()
        this.setupRealtimeSubscription()
      },
      
      async loadStocks() {
        try {
          const response = await fetch('/api/stocks?per_page=50')
          const data = await response.json()
          this.stocks = data.data || data
          this.loading = false
        } catch (error) {
          console.error('Error loading stocks:', error)
          this.loading = false
        }
      },
      
      setupRealtimeSubscription() {
        const subscription = realtimeManager.subscribeToTable('stock_prices', (payload) => {
          const formattedPayload = supabaseUtils.formatPayload(payload)
          
          if (formattedPayload.event === 'UPDATE') {
            const stockIndex = this.stocks.findIndex(stock => stock.id === formattedPayload.record.id)
            if (stockIndex !== -1) {
              const oldStock = this.stocks[stockIndex]
              const newStock = formattedPayload.record
              
              // Update the stock
              this.stocks[stockIndex] = newStock
              
              // Animate the change
              this.$nextTick(() => {
                const stockElement = document.querySelector(`[data-stock-id="${newStock.id}"]`)
                if (stockElement) {
                  this.animateStockChange(stockElement, oldStock, newStock)
                }
              })
            }
          }
        })
        
        this.connectionStatus = realtimeManager.getConnectionStatus()
      },
      
      animateStockChange(element, oldStock, newStock) {
        const priceElement = element.querySelector('.price')
        const changeElement = element.querySelector('.change')
        
        if (priceElement) {
          const direction = newStock.change > 0 ? 'up' : newStock.change < 0 ? 'down' : 'neutral'
          animatePriceChange(priceElement, direction)
        }
        
        if (changeElement) {
          gsap.fromTo(changeElement,
            { scale: 1.2, opacity: 0.5 },
            { scale: 1, opacity: 1, duration: 0.3, ease: 'power2.out' }
          )
        }
      },
      
      formatPrice(price) {
        return '$' + parseFloat(price).toFixed(2)
      },
      
      formatChange(change) {
        const sign = change >= 0 ? '+' : ''
        return sign + '$' + Math.abs(change).toFixed(2)
      },
      
      formatChangePercent(changePercent) {
        const sign = changePercent >= 0 ? '+' : ''
        return sign + changePercent.toFixed(2) + '%'
      },
      
      getChangeDirection(change) {
        if (change > 0) return 'up'
        if (change < 0) return 'down'
        return 'neutral'
      }
    }
  }
})
