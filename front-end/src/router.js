// src/router.js
import { createRouter, createWebHistory } from 'vue-router';
import ProdutoLista from './components/ProdutoLista.vue';
import UsuarioLista from './components/UsuarioLista.vue';
import CategoriaLista from './components/CategoriaLista.vue';
import FornecedorLista from './components/FornecedorLista.vue';
import EstoqueLista from './components/EstoqueLista.vue';
import HomeApp from './components/HomeApp.vue';
import AuthUsuario from './components/AuthUsuario.vue';
import { checkAdminExists } from './services/userService';
import AcessoNegado from './components/AcessoNegado.vue';


const routes = [
  {
    path: '/login',
    name: 'AuthUsuario',
    component: AuthUsuario,
  },
  {
    path: '/produtos',
    name: 'ProdutoLista',
    component: ProdutoLista,
    meta: { requiresAuth: true },
  },
  {
    path: '/usuarios',
    name: 'UsuarioLista',
    component: UsuarioLista,
    //meta: { requiresAuth: true }, // fazemos a lógica no beforeEach
  },
  {
    path: '/categorias',
    name: 'CategoriaLista',
    component: CategoriaLista,
    meta: { requiresAuth: true },
  },
  {
    path: '/fornecedores',
    name: 'FornecedorLista',
    component: FornecedorLista,
    meta: { requiresAuth: true },
  },
  {
    path: '/estoques',
    name: 'EstoqueLista',
    component: EstoqueLista,
    meta: { requiresAuth: true },
  },
  {
    path: '/home',
    name: 'HomeApp',
    component: HomeApp,
    meta: { requiresAuth: true },
  },
  {
    path: '/sair',
    name: 'Sair',
    component: AuthUsuario,
  },
  {
    path: '/',
    name: 'Default',
    component: AuthUsuario,
  },
  {
    path: '/acesso-negado',
    name: 'AcessoNegado',
    component: AcessoNegado, // Criar um componente para exibir a mensagem
  }
];

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes,
});


// Middleware para proteger as rotas
router.beforeEach(async (to, from, next) => {
  
  const usuarioLogado = JSON.parse(localStorage.getItem('usuario_logado'));
  
  // Verifica se a rota é '/usuarios' e se a query 'fromButton' está presente
  if (to.name === 'UsuarioLista') {
    try {
      const adminExists = await checkAdminExists();
            
      // Permitir acesso a /usuarios se não houver administrador cadastrado
      if (adminExists ==  null && (to.query.fromButton && to.query.fromButton === 'true')) {
        next(); // Permitir o cadastro de administrador
        return;
      }

      // Se já existe um administrador, proteger a rota
      if (adminExists) {
        
        // Se o usuário não está logado, redirecionar para o login
        if (usuarioLogado == null) {
          next('/login');
          return;
        }
        
        // Verificar se o tipo_usuario do usuário logado é "Administrador"
        if (usuarioLogado.usuario.tipo_usuario != 'Administrador') {
          console.warn('Acesso negado: usuário não é administrador');
          next('/acesso-negado'); // Redireciona para uma página de acesso negado ou outra página apropriada
          return;
        }
      }
    } catch (err) {
      console.error('Erro ao verificar administrador:', err);
      next('/login'); // Redireciona para o login em caso de erro
      return;
    }
  }

  // Proteção das outras rotas que exigem autenticação
  if (to.matched.some(record => record.meta.requiresAuth)) {
    if (usuarioLogado == null) {
      next('/login');
      return;
    }
  }
  next(); // Permite o acesso se todas as condições forem atendidas
});

export default router;
