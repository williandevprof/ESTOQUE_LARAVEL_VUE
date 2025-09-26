<!-- src/components/UserProfile.vue -->
<template>
    <div class="user-profile">
      <font-awesome-icon icon="user-circle" class="user-icon" />
      <span class="user-name">ola {{ userName }}</span>
    </div>
  </template>
  
<script>
export default {
    data() {
        return {
        userName: '' // Armazena o nome do usuário logado
        };
    },
    mounted() {
        // Busca o nome do usuário logado no localStorage após a montagem
        this.loadUserName();
    },
    methods: {
        loadUserName() {
        const user = JSON.parse(localStorage.getItem('usuario_logado'));
        
            if (user && user.usuario && user.usuario.nome_usuario) {
                this.userName = user.usuario.nome_usuario;
            } else {
                console.error('Usuário logado não encontrado ou estrutura incorreta');
            }
        }
    }
};
</script>
  
<style scoped>
    .user-profile {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin-right: 20px;
}

.user-icon {
    font-size: 24px;
    margin-right: 8px;
    color: #007bff;
}

.user-name {
    font-size: 18px;
    font-weight: bold;
    color: #333;
}
</style>
  