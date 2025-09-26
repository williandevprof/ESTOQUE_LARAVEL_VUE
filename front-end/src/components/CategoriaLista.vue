<template>
    <div class="container mt-4">

      <MenuApp />

      <h1 class="mb-4 text-center">Lista de Categorias</h1>
      <button class="btn btn-success mb-3" 
      @click="openModal"
      v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
      Cadastrar Categoria
      </button>
  
      <table class="table table-bordered table-hover table-striped">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>Nome da Categoria</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="categoria in categorias" :key="categoria.idcategoria_produto">
            <td>{{ categoria.idcategoria_produto }}</td>
            <td>{{ categoria.nome_categoria }}</td>
            <td>
              <button class="btn btn-primary" 
              @click="editCategory(categoria)"
              v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
              Editar
              </button>
            </td>
          </tr>
        </tbody>
      </table>
  
      <!-- Modal Categoria -->
      <div v-if="modalVisible" class="modal fade show" tabindex="-1" role="dialog" style="display: block;">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ localCategoria.idcategoria_produto ? 'Editar Categoria' : 'Cadastrar Categoria' }}</h5>
              <button type="button" class="close" @click="closeModal">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form @submit.prevent="saveCategory">
                <div class="form-group">
                  <label for="nome_categoria">Nome da Categoria</label>
                  <input
                    type="text"
                    id="nome_categoria"
                    v-model="localCategoria.nome_categoria"
                    class="form-control"
                    required
                  />
                </div>
                <button type="submit" class="btn btn-primary">{{ localCategoria.idcategoria_produto ? 'Salvar Alterações' : 'Cadastrar' }}</button>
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
        categorias: [],
        modalVisible: false,
        localCategoria: {
          nome_categoria: ''
        },
      };
    },
    methods: {
      async fetchCategorias() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/categorias`);
          this.categorias = response.data;
        } catch (error) {
          console.error('Erro ao buscar categorias:', error);
        }
      },
      openModal() {
        this.localCategoria = { nome_categoria: '' };
        this.modalVisible = true;
      },
      editCategory(categoria) {
        this.localCategoria = { ...categoria };
        this.modalVisible = true;
      },
      async saveCategory() {
        try {
          if (this.localCategoria.idcategoria_produto) {
            await axios.put(`${axios.defaults.baseURL}/atualizarcategoria/${this.localCategoria.idcategoria_produto}`, this.localCategoria);
            alert('Categoria atualizada com sucesso!');
          } else {
            await axios.post(`${axios.defaults.baseURL}/inserircategoria`, this.localCategoria);
            alert('Categoria cadastrada com sucesso!');
          }
          this.modalVisible = false;
          this.fetchCategorias();
        } catch (error) {
          console.error('Erro ao salvar categoria:', error);
        }
      },
      closeModal() {
        this.modalVisible = false;
      },
    },
    mounted() {
      this.fetchCategorias();
    }
  };
  </script>
  
  <style scoped>
  .modal-backdrop {
    position: relative;
  }
  </style>
  