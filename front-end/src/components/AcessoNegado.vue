<template>
    <div class="access-denied-container">
      <div class="access-denied-content">
        <h1>Acesso Negado</h1>
        <p>Você não tem permissão para acessar esta página.</p>
        <router-link to="/home" class="home-button">Voltar para a Home</router-link>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: 'AcessoNegado',
  }
  </script>
  
  <style scoped>
  .access-denied-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
  }
  
  .access-denied-content {
    text-align: center;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    max-width: 400px;
    width: 100%;
  }
  
  h1 {
    font-size: 48px;
    color: #ff4b2b;
    margin-bottom: 20px;
  }
  
  p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #333;
  }
  
  .home-button {
    display: inline-block;
    padding: 10px 25px;
    font-size: 16px;
    color: #fff;
    background-color: #ff4b2b;
    border-radius: 25px;
    text-decoration: none;
    transition: background-color 0.3s;
  }
  
  .home-button:hover {
    background-color: #ff1e00;
  }
  </style>
  