<template>
    <div class="container mt-4">

      <MenuApp />

      <h1 class="mb-4 text-center">Lista de Estoques</h1>
  
      <button class="btn btn-success mb-3" 
      @click="openModal()">
      Cadastrar Estoque
      </button>
  
      <table class="table table-bordered table-hover table-striped">
        <thead class="thead-dark">
          <tr>
            <th>Produto</th>
            <th>Fornecedor</th>
            <th>Quantidade</th>
            <th>Estoque Mínimo</th>
            <th>Preço de Custo</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="estoque in estoques" :key="estoque.idestoque">
            <td>{{ estoque.produto_fornecedor?.produto?.nome_produto }}</td>
            <td>{{ estoque.produto_fornecedor?.fornecedor?.nome_fornecedor }}</td>
            <td>{{ estoque.quantidade_estoque }}</td>
            <td>{{ estoque.produto_fornecedor?.produto?.estoque_minimo }}</td>
            <td>{{ estoque.produto_fornecedor?.preco_custo }}</td>
            <td>
              <button class="btn btn-primary" 
              @click="editStock(estoque)"
              v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
              Editar
            </button>
            </td>
          </tr>
        </tbody>
      </table>
  
      <!-- Modal Estoque -->
      <div v-if="modalVisible" class="modal fade show" tabindex="-1" role="dialog" style="display: block;">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ isEdit ? 'Editar Estoque' : 'Cadastrar Estoque' }}</h5>
              <button type="button" class="close" @click="closeModal">
                <span>&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form @submit.prevent="isEdit ? updateStock() : saveStock()">
                <div class="form-group">
                  <label for="produto">Produto</label>
                  <select v-model="form.idproduto" class="form-control" required>
                    <option v-for="produto in produtos" :key="produto.idproduto" :value="produto.idproduto">
                      {{ produto.nome_produto }}
                    </option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="fornecedor">Fornecedor</label>
                  <select v-model="form.idfornecedor" class="form-control" required>
                    <option v-for="fornecedor in fornecedores" :key="fornecedor.idfornecedor" :value="fornecedor.idfornecedor">
                      {{ fornecedor.nome_fornecedor }}
                    </option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="quantidade">Quantidade em Estoque</label>
                  <input type="number" v-model="form.quantidade_estoque" class="form-control" required />
                </div>
                <div class="form-group">
                  <label for="preco_custo">Preço de Custo</label>
                  <input type="text" v-model="form.preco_custo" class="form-control" required />
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
                  <button type="submit" class="btn btn-primary">{{ isEdit ? 'Salvar Alterações' : 'Cadastrar' }}</button>
                </div>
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
        estoques: [],
        produtos: [],
        fornecedores: [],
        form: {
          idproduto: null,
          idfornecedor: null,
          quantidade_estoque: null,
          preco_custo: null,
        },
        modalVisible: false,
        isEdit: false,
        editingEstoqueId: null,
      };
    },
    methods: {
      async fetchEstoques() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/estoques`);
          console.log(response.data);
          this.estoques = response.data;
        } catch (error) {
          console.error('Erro ao buscar estoques:', error);
        }
      },
      async fetchProdutos() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/produtos`);
          this.produtos = response.data;
        } catch (error) {
          console.error('Erro ao buscar produtos:', error);
        }
      },
      async fetchFornecedores() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/fornecedores`);
          this.fornecedores = response.data;
        } catch (error) {
          console.error('Erro ao buscar fornecedores:', error);
        }
      },
      openModal() {
        this.isEdit = false;
        this.resetForm();
        this.modalVisible = true;
      },
      closeModal() {
        this.modalVisible = false;
        this.resetForm();
      },
      resetForm() {
        this.form = {
          idproduto: null,
          idfornecedor: null,
          quantidade_estoque: null,
          preco_custo: null,
        };
        this.editingEstoqueId = null;
      },
      async saveStock() {
        try {
          const response = await axios.post(`${axios.defaults.baseURL}/inserirestoque`, this.form);
          this.estoques.push(response.data.estoque);
          alert("Item cadastrado com sucesso!");
          this.closeModal();
          await this.fetchEstoques(); 
        } catch (error) {
          console.error('Erro ao cadastrar estoque:', error);
        }
      },
      editStock(estoque) {
        this.isEdit = true;
        this.form = {
          idproduto: estoque.produto_fornecedor.idproduto,
          idfornecedor: estoque.produto_fornecedor.idfornecedor,
          quantidade_estoque: estoque.quantidade_estoque,
          preco_custo: estoque.produto_fornecedor.preco_custo,
        };
        this.editingEstoqueId = estoque.idestoque;
        this.modalVisible = true;
      },
      async updateStock() {
        try {
          const response = await axios.put(`${axios.defaults.baseURL}/atualizarestoque/${this.editingEstoqueId}`, this.form);
          const index = this.estoques.findIndex((e) => e.idestoque === this.editingEstoqueId);
          if (index !== -1) {
            this.estoques[index] = response.data.estoque; 
          }
          alert("Item alterado com sucesso!");
          this.closeModal();
          await this.fetchEstoques(); 
        } catch (error) {
          console.error('Erro ao atualizar estoque:', error);
        }
      },
    },
    async created() {
      await this.fetchEstoques();
      await this.fetchProdutos();
      await this.fetchFornecedores();
    },
  };
  </script>
  
  <style scoped>
  .modal-backdrop {
    position: relative;
  }
  </style>
  