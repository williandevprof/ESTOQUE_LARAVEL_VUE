<template>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
      <a class="navbar-brand" href="#">Meu Sistema</a>
      <button
        class="navbar-toggler"
        type="button"
        data-toggle="collapse"
        data-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <router-link class="nav-link" to="/home">Home</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/produtos">Produtos</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/estoques">Estoque</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/fornecedores">Fornecedor</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/usuarios">Usuário</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/categorias">Categoria</router-link>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#" @click="logout">Sair</a> <!-- Mudança aqui -->
          </li>
        </ul>

        
        <UserProfile /> <!-- Aqui usamos o perfil do usuário -->
    
      </div>
    </nav>
  </template>
  
  <script>
  import UserProfile from './UserProfile.vue';

  export default {
    name: 'MenuApp',
    components: {
      UserProfile,
    },
    methods: {
        logout() {
            // Limpar o localStorage
            localStorage.removeItem('usuario_logado');
            
            // Redirecionar para a página de login
            this.$router.push({ path: '/login' });
        }
    }
  };
  </script>
  
  <style scoped>
  /* Adicione estilos personalizados aqui, se necessário */
  </style>
  