<template>
    <div class="container mt-4">
      <h1 class="text-center mb-4">Tela Inicial</h1>

      <MenuApp />
  
      <h2>Produtos com Estoque Baixo</h2>
      <table class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th>Nome do Produto</th>
            <th>Quantidade em Estoque</th>
            <th>Estoque Mínimo</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="produto in produtosEstoqueBaixo" :key="produto.idproduto">
            <td>{{ produto.nome_produto }}</td>
            <td>{{ produto.quantidade_estoque }}</td>
            <td>{{ produto.estoque_minimo }}</td>
          </tr>
        </tbody>
      </table>
  
      <h2>Produtos a Vencer nos Próximos 30 Dias</h2>
      <table class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th>Nome do Produto</th>
            <th>Data de Validade</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="produto in produtosProximosVencimento" :key="produto.idproduto">
            <td>{{ produto.nome_produto }}</td>
            <td>{{ formatDate(produto.data_validade) }}</td>
          </tr>
        </tbody>
      </table>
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
        produtosEstoqueBaixo: [],
        produtosProximosVencimento: [],
      };
    },
    methods: {
      async fetchProdutosEstoqueBaixo() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/produtosestoquebaixo`);
          this.produtosEstoqueBaixo = response.data;
        } catch (error) {
          console.error('Erro ao buscar produtos com estoque baixo:', error);
        }
      },
      async fetchProdutosProximosVencimento() {
        try {
          const response = await axios.get(`${axios.defaults.baseURL}/produtosproximosvencimento`);
          this.produtosProximosVencimento = response.data;
        } catch (error) {
          console.error('Erro ao buscar produtos próximos do vencimento:', error);
        }
      },
      formatDate(dateString) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString(undefined, options);
      },
    },
    async created() {
      await this.fetchProdutosEstoqueBaixo();
      await this.fetchProdutosProximosVencimento();
    },
  };
  </script>
  
  <style scoped>
  .table {
    margin-bottom: 2rem;
  }
  </style>
  