import './bootstrap';
import { createApp } from 'vue';
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import PropertySearch from './components/PropertySearch.vue';

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    const app = createApp(PropertySearch);
    app.use(ElementPlus);
    app.mount('#vue-app');
});
