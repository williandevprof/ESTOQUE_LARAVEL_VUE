import { createApp } from 'vue'
import App from './App.vue'
import router from './router'; // Importa o router

import axios from 'axios';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';


const baseURL = 'http://127.0.0.1:8000/api'; // Defina a URL base

axios.defaults.baseURL = baseURL; // Configure o Axios para usar a URL base
axios.defaults.withCredentials = true;

import { library } from '@fortawesome/fontawesome-svg-core';
import { faUserCircle } from '@fortawesome/free-solid-svg-icons'; // Ícone específico
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

// Adicione o ícone à biblioteca
library.add(faUserCircle);

// Cria a instância do app
const app = createApp(App);

// Usa o router
app.use(router);

// Registra o componente global do Font Awesome
app.component('font-awesome-icon', FontAwesomeIcon);

// Monta a instância do Vue na página
app.mount('#app');





