<template>
  <div class="container mt-4">

    <MenuApp />

    <div>
      
      <autocomplete
        v-model="searchTerm"
        :fetch-suggestions="produtosAutoComplete"
        :options="produtosFiltrados"
        placeholder="Buscar produtos..."
        @select="onSelectProduct"
      />
    </div>
    
    <h1 class="mb-4 text-center">Lista de Produtos</h1>
    <button class="btn btn-success mb-3" 
    @click="openModal()"
    v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
    Novo Produto
    </button>

    <table class="table table-bordered table-hover table-striped">
      <thead class="thead-dark">
        <tr>
          <th>Nome</th>
          <th>Descrição</th>
          <th>Preço</th>
          <th>Estoque Mínimo</th>
          <th>Validade</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="produto in produtos" :key="produto.idproduto">
          <td>{{ produto.nome_produto }}</td>
          <td>{{ produto.descricao_produto }}</td>
          <td>{{ formatCurrency(produto.preco_venda) }}</td>
          <td>{{ produto.estoque_minimo }}</td>
          <td>{{ formatDate(produto.data_validade) }}</td>
          <td>                     
            <button
              class="btn btn-primary"
              @click="editProduct(produto)"
              v-if="userLogado.usuario.tipo_usuario === 'Administrador'">
            Editar
          </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal para Novo/Editar Produto -->
    <div v-if="showModal" class="modal" tabindex="-1" role="dialog" @click.self="closeModal">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ produtoId ? 'Editar Produto' : 'Novo Produto' }}</h5>
            <button type="button" class="close" @click="closeModal">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="produtoId ? atualizarProduto() : adicionarProduto()">
              <div class="form-group">
                <label for="nome_produto">Nome do Produto</label>
                <input type="text" id="nome_produto" v-model="produto.nome_produto" class="form-control" required>
              </div>
              <div class="form-group">
                <label for="idcategoria_produto">Categoria</label>
                <select id="idcategoria_produto" v-model="produto.idcategoria_produto" class="form-control" required>
                  <option value="" disabled>Selecione uma categoria</option>
                  <option v-for="categoria in categorias" :key="categoria.idcategoria_produto" :value="categoria.idcategoria_produto">
                    {{ categoria.nome_categoria }}
                  </option>
                </select>
              </div>
              <div class="form-group">
                <label for="descricao_produto">Descrição</label>
                <textarea id="descricao_produto" v-model="produto.descricao_produto" class="form-control"></textarea>
              </div>
              <div class="form-group">
                <label for="preco_venda">Preço de Venda</label>
                <input type="number" id="preco_venda" v-model="produto.preco_venda" class="form-control" step="0.01" required>
              </div>
              <div class="form-group">
                <label for="estoque_minimo">Estoque Mínimo</label>
                <input type="number" id="estoque_minimo" v-model="produto.estoque_minimo" class="form-control" required>
              </div>
              <div class="form-group">
                <label for="data_validade">Data de Validade</label>
                <input type="date" id="data_validade" v-model="produto.data_validade" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary">{{ produtoId ? 'Salvar Alterações' : 'Cadastrar Produto' }}</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div v-if="showModal" class="modal-backdrop fade show"></div>
  </div>
</template>

<script>
import axios from 'axios';
import MenuApp from './MenuApp.vue';
import Autocomplete from 'vue3-autocomplete';

export default {
  components: {
    MenuApp,
    Autocomplete
  },
  data() {
    return {
      userLogado : JSON.parse(localStorage.getItem('usuario_logado')),
      produtos: [],
      categorias: [],
      searchQuery: '',
      produtosFiltrados: [],
      searchTerm: '',
      produto: {
        idproduto: null,
        nome_produto: '',
        idcategoria_produto: '',
        descricao_produto: '',
        preco_venda: '',
        estoque_minimo: '',
        data_validade: '',
      },
      showModal: false,
      produtoId: null,
    };
  },
  methods: {      
    formatCurrency(value) {
      return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
    },
    formatDate(date) {
      const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
      return new Date(date).toLocaleDateString('pt-BR', options);
    },
    openModal() {
      this.resetForm();
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },
    resetForm() {
      this.produto = {
        idproduto: null,
        nome_produto: '',
        idcategoria_produto: '',
        descricao_produto: '',
        preco_venda: '',
        estoque_minimo: '',
        data_validade: '',
      };
      this.produtoId = null;
    },
    onSelectProduct(selectedProduct) {
      // Ação a ser tomada quando um produto é selecionado
      console.log('Produto selecionado:', selectedProduct);
      this.searchTerm = selectedProduct.nome_produto; // Atualiza o campo de entrada com o nome do produto selecionado
    },
    async produtosAutoComplete(query) {
      console.log("ola");
      if (query.length < 3) {
        this.produtosFiltrados = [];
        return;
      }

      try {         
          const response = await axios.get(`${axios.defaults.baseURL}/filtrarprodutos/search?query=${query}`);
          this.produtosFiltrados = response.data; // Use response.data diretamente
          console.log(this.produtosFiltrados);
        } catch (error) {
          console.error('Erro ao filtrar produtos:', error);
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
    editProduct(produto) {
      this.produto = { ...produto }; // Clone produto para evitar mutações
      this.produtoId = produto.idproduto;
      this.showModal = true;
    },
    async adicionarProduto() {
      try {
        const response = await axios.post(`${axios.defaults.baseURL}/inserirproduto`, this.produto);
        this.produtos.push(response.data);
        alert('Produto cadastrado com sucesso!');
        this.closeModal();
        this.fetchProdutos();
      } catch (error) {
        console.error('Erro ao cadastrar produto:', error);
        alert('Erro ao cadastrar produto. Tente novamente.');
      }
    },
    async atualizarProduto() {
      try {
        await axios.put(`${axios.defaults.baseURL}/atualizarproduto/${this.produtoId}`, this.produto);
        alert('Produto atualizado com sucesso!');
        this.closeModal();
        this.fetchProdutos();
      } catch (error) {
        console.error('Erro ao atualizar produto:', error);
        alert('Erro ao atualizar produto. Tente novamente.');
      }
    },
    async fetchCategories() {
      try {
        const response = await axios.get(`${axios.defaults.baseURL}/categorias`);
        this.categorias = response.data;
      } catch (error) {
        console.error('Erro ao buscar categorias:', error);
      }
    },
  },
  async mounted() {
    try {
      const response = await axios.get(`${axios.defaults.baseURL}/produtos`);
      this.produtos = response.data;
      await this.fetchCategories();
    } catch (error) {
      console.error('Erro ao buscar produtos:', error);
    }
  },
};
</script>

<style scoped>
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
}
.modal {
  display: block; /* Assegure-se de que o modal é exibido */
}
</style>
