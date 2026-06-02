import { createRouter, createWebHistory } from 'vue-router'
import ProductsView from '../views/ProductsView.vue'
import CartView from '../views/CartView.vue'
import SalesView from '../views/SalesView.vue'
import SaleDetailView from '../views/SaleDetailView.vue'

const routes = [
  { path: '/', name: 'products', component: ProductsView },
  { path: '/cart', name: 'cart', component: CartView },
  { path: '/sales', name: 'sales', component: SalesView },
  { path: '/sales/:id', name: 'sale', component: SaleDetailView, props: true },
]

export default createRouter({
  history: createWebHistory(),
  routes,
})
