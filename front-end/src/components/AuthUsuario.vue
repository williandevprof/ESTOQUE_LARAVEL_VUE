<template>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center">Login</h2>
                <form @submit.prevent="login">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" v-model="email" class="form-control" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Senha</label>
                        <input type="password" v-model="password" class="form-control" id="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Entrar</button>
                    <div v-if="error" class="alert alert-danger mt-2">{{ error }}</div>
                </form>

                <br><br><br>
                <!-- Botão para cadastrar administrador, se não houver um -->
                <div v-if="!adminExists">
                    <button @click="cadastrarAdministrador">Cadastrar um Administrador</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import { checkAdminExists } from '../services/userService';

export default {
    data() {
        return {
            email: '',
            password: '',
            error: null,
            adminExists: false,
        };
    },
    created() {
        this.verificarAdmin();
    },
    methods: {
        async verificarAdmin() {
            this.adminExists = await checkAdminExists();
        },
        async cadastrarAdministrador() {
            // Redirecionar para a rota de usuários
            this.$router.push({ path: '/usuarios', query: { fromButton: true } });
        },
        async login() {
            try {
                this.error = null;

                const response = await axios.post(`${axios.defaults.baseURL}/login`, {
                    email_usuario: this.email,
                    senha_usuario: this.password,
                });
               
                localStorage.setItem('usuario_logado', JSON.stringify(response.data));
                
                alert(response.data.message); // Alerta de sucesso

                this.$router.push({ path: '/home'});

                // Redirecionar ou armazenar o usuário logado conforme necessário
            } catch (err) {
                this.error = err.response.data.message || 'Erro ao fazer login';
            }
        },
    },
};
</script>

<style scoped>
.container {
    max-width: 500px;
}
</style>
