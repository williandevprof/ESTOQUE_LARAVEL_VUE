<template>
    <div class="container mt-4">

      <MenuApp />

      <h1 class="mb-4 text-center">Lista de Fornecedores</h1>
      <button class="btn btn-success mb-3" 
      @click="openModal"
      v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
      Cadastrar Fornecedor
      </button>
  
      <table class="table table-bordered table-hover table-striped">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CNPJ</th>
            <th>Telefone</th>
            <th>Email</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="fornecedor in fornecedores" :key="fornecedor.idfornecedor">
            <td>{{ fornecedor.idfornecedor }}</td>
            <td>{{ fornecedor.nome_fornecedor }}</td>
            <td>{{ fornecedor.cnpj }}</td>
            <td>{{ fornecedor.telefone_fornecedor }}</td>
            <td>{{ fornecedor.email_fornecedor }}</td>
            <td>
              <button class="btn btn-primary" 
              @click="editFornecedor(fornecedor)"
              v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
              Editar
              </button>
            </td>
          </tr>
        </tbody>
      </table>
  
      <!-- Modal Fornecedor -->
      <div v-if="modalVisible" class="modal fade show" tabindex="-1" role="dialog" style="display: block;">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ localFornecedor.idfornecedor ? 'Editar Fornecedor' : 'Cadastrar Fornecedor' }}</h5>
              <button type="button" class="close" @click="closeModal">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form @submit.prevent="saveFornecedor">
                <div class="form-group">
                  <label for="nome_fornecedor">Nome</label>
                  <input
                    type="text"
                    id="nome_fornecedor"
                    v-model="localFornecedor.nome_fornecedor"
                    class="form-control"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="cnpj">CNPJ</label>
                  <input
                    type="text"
                    id="cnpj"
                    v-model="localFornecedor.cnpj"
                    class="form-control"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="telefone_fornecedor">Telefone</label>
                  <input
                    type="text"
                    id="telefone_fornecedor"
                    v-model="localFornecedor.telefone_fornecedor"
                    class="form-control"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="email_fornecedor">Email</label>
                  <input
                    type="email"
                    id="email_fornecedor"
                    v-model="localFornecedor.email_fornecedor"
                    class="form-control"
                    required
                  />
                </div>
  
                <button type="submit" class="btn btn-primary">{{ localFornecedor.idfornecedor ? 'Salvar Alterações' : 'Cadastrar' }}</button>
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
  
  export default {
    components: {
      MenuApp,
    },
    data() {
      return {
        userLogado : JSON.parse(localStorage.getItem('usuario_logado')),
        fornecedores: [],
        modalVisible: false,
        localFornecedor: {
          nome_fornecedor: '',
          cnpj: '',
          telefone_fornecedor: '',
          email_fornecedor: ''
        },
      };
    },
    methods: {
      async fetchFornecedores() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/fornecedores`);
          this.fornecedores = response.data;
        } catch (error) {
          console.error('Erro ao buscar fornecedores:', error);
        }
      },
      openModal() {
        this.localFornecedor = { nome_fornecedor: '', cnpj: '', telefone_fornecedor: '', email_fornecedor: '' };
        this.modalVisible = true;
      },
      editFornecedor(fornecedor) {
        this.localFornecedor = { ...fornecedor };
        this.modalVisible = true;
      },
      async saveFornecedor() {
        try {
          if (this.localFornecedor.idfornecedor) {
            await axios.put(`${axios.defaults.baseURL}/atualizarfornecedor/${this.localFornecedor.idfornecedor}`, this.localFornecedor);
            alert('Fornecedor atualizado com sucesso!');
          } else {
            await axios.post(`${axios.defaults.baseURL}/inserirfornecedor`, this.localFornecedor);
            alert('Fornecedor cadastrado com sucesso!');
          }
          this.modalVisible = false;
          this.fetchFornecedores();
        } catch (error) {
          console.error('Erro ao salvar fornecedor:', error);
        }
      },
      closeModal() {
        this.modalVisible = false;
      },
    },
    mounted() {
      this.fetchFornecedores();
    }
  };
  </script>
  
  <style scoped>
  .modal-backdrop {
    position: relative;
  }
  </style>
  