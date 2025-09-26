<template>
  <div class="container mt-4">

    <MenuApp />

    <h1 class="mb-4 text-center">Lista de Usuários</h1>
    <button class="btn btn-success mb-3" @click="openModal">Cadastrar Usuário</button>

    <table class="table table-bordered table-hover table-striped">
      <thead class="thead-dark">
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Celular</th>
          <th>Email</th>
          <th>Tipo</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="usuario in usuarios" :key="usuario.idusuario">
          <td>{{ usuario.idusuario }}</td>
          <td>{{ usuario.nome_usuario }}</td>
          <td>{{ usuario.celular_usuario }}</td>
          <td>{{ usuario.email_usuario }}</td>
          <td>{{ usuario.tipo_usuario }}</td>
          <td>
           
            <button
              class="btn btn-primary"
              @click="editUser(usuario)"
              v-if="usuario.tipo_usuario === 'Comum' || (usuario.tipo_usuario == 'Administrador' && usuario.idusuario === userLogado.usuario.idusuario)"
            >
            Editar
          </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Usuário -->
    <div v-if="modalVisible" class="modal fade show" tabindex="-1" role="dialog" style="display: block;">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ localUsuario.idusuario ? 'Editar Usuário' : 'Cadastrar Usuário' }}</h5>
            <button type="button" class="close" @click="closeModal">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="saveUser">
              <div class="form-group">
                <label for="nome_usuario">Nome</label>
                <input
                  type="text"
                  id="nome_usuario"
                  v-model="localUsuario.nome_usuario"
                  class="form-control"
                  required
                />
              </div>
              <div class="form-group">
                <label for="celular_usuario">Celular</label>
                <input
                  type="text"
                  id="celular_usuario"
                  v-model="localUsuario.celular_usuario"
                  class="form-control"
                  required
                />
              </div>
              <div class="form-group">
                <label for="email_usuario">Email</label>
                <input
                  type="email"
                  id="email_usuario"
                  v-model="localUsuario.email_usuario"
                  class="form-control"
                  required
                />
              </div>
              <div class="form-group">
                <label for="senha_usuario">Senha</label>
                <input
                  type="password"
                  id="senha_usuario"
                  v-model="localUsuario.senha_usuario"
                  class="form-control"
                  required
                />
              </div>
              <div class="form-group">
                <label for="tipo_usuario">Tipo</label>
                <select
                  id="tipo_usuario"
                  v-model="localUsuario.tipo_usuario"
                  class="form-control"
                  required
                >
                  <option value="" disabled>Selecione o tipo de usuário</option>
                  <!-- Se não houver administrador, mostrar apenas a opção 'Administrador' -->
                  <option v-if="!adminExists" value="Administrador">Administrador</option>

                  <!-- se houver aministrador cadastrado, mostra as duas opções para um novo cadastro -->
                  <option v-if="adminExists" value="Comum">Comum</option>
                  <option v-if="adminExists" value="Administrador">Administrador</option>

                </select>
              </div>

              <button type="submit" class="btn btn-primary">{{ localUsuario.idusuario ? 'Salvar Alterações' : 'Cadastrar' }}</button>
            </form>
          </div>
        </div>
      </div>
      <div class="modal-backdrop fade show"></div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import MenuApp from './MenuApp.vue';
import { checkAdminExists } from '../services/userService';



export default {
  components: {
    MenuApp,
  },
  data() {
    return {
      userLogado : JSON.parse(localStorage.getItem('usuario_logado')),
      usuarios: [],
      modalVisible: false,
      localUsuario: {
        nome_usuario: '',
        celular_usuario: '',
        email_usuario: '',
        senha_usuario: '',
        tipo_usuario: ''    
      },
      adminExists: false, // Variável para verificar se existe um administrador
    };
  },
  created() {
    this.verificarAdmin();  
  },
  methods: {
    async fetchUsuarios() {
      try {
        const response = await axios.get(`${axios.defaults.baseURL}/usuarios`);
        this.usuarios = response.data;
      } catch (error) {
        console.error('Erro ao buscar usuários:', error);
      }
    },
    async verificarAdmin() {      
        this.adminExists = await checkAdminExists();        
    },
    openModal() {
      this.localUsuario = { nome_usuario: '', celular_usuario: '', email_usuario: '', senha_usuario: '', tipo_usuario: '' };
      this.verificarAdmin(); // Verificar a existência de administradores antes de abrir o modal
      this.modalVisible = true;
    },
    editUser(usuario) {
      this.localUsuario = { ...usuario };
      this.verificarAdmin(); // Verificar a existência de administradores ao editar
      this.modalVisible = true;
    },
    async saveUser() {
      try {
        if (this.localUsuario.idusuario) {
          await axios.put(`${axios.defaults.baseURL}/usuarios/${this.localUsuario.idusuario}`, this.localUsuario);
          alert('Usuário atualizado com sucesso!');
        } else {
          // Incluindo o campo de senha no objeto localUsuario
          this.localUsuario.senha_usuario = this.localUsuario.senha_usuario || ''; // Defina a senha como vazia se não houver
          await axios.post(`${axios.defaults.baseURL}/usuarios`, this.localUsuario);
          alert('Usuário cadastrado com sucesso!');

          // se estiver cadastando o 1º usuário e não estiver logado redireciona para o login
          const usuarioLogado = JSON.parse(localStorage.getItem('usuario_logado'));
          if(usuarioLogado == null)
          {
            this.$router.push({ path: '/login'}); 
          }
        }
        this.modalVisible = false;
        this.fetchUsuarios();
      } catch (error) {
        console.error('Erro ao salvar usuário:', error.response.data);
        alert('Erro ao salvar usuário: ' + (error.response.data.message || 'Erro desconhecido'));
      }
    },
    closeModal() {
      this.modalVisible = false;
    },
  },
  mounted() {
    this.fetchUsuarios();
  }
};
</script>

<style scoped>
.modal-backdrop {
  position: relative;
}
</style>
