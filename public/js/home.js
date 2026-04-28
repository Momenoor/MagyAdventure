document.addEventListener('alpine:init', () => {
    Alpine.data('welcomeData', () => ({
        cartOpen: false,
        loginOpen: false,
        authTab: 'login',
        filterActive: 'All',
        cartItems: [
            { id: 1, name: 'Desert Dune Trek', date: 'May 10–12, 2025', price: 380, icon: '🏜️' },
            { id: 2, name: 'Hatta Mountain Camp', date: 'Jun 7–9, 2025', price: 220, icon: '⛰️' }
        ],
        get cartTotal() {
            return this.cartItems.reduce((s, i) => s + i.price, 0);
        },
        get cartCount() {
            return this.cartItems.length;
        },
        removeItem(id) {
            this.cartItems = this.cartItems.filter(i => i.id !== id);
        },
        addToCart(name, date, price, icon) {
            this.cartItems.push({ id: Date.now(), name, date, price, icon });
            this.cartOpen = true;
        }
    }));
});
