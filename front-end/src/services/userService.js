// src/services/userService.js
import axios from 'axios';

// Função para verificar se existe um administrador
export const checkAdminExists = async () => {
  try {
    const response = await axios.get(`${axios.defaults.baseURL}/adminexists`); // Rota para verificar se existe um admin    
    return response.data.exists; // Supondo que a API retorne { exists: true/false }
  } catch (error) {
    console.error('Erro ao verificar se o admin existe:', error);
    return false; // Se houver um erro, assume-se que não há admin
  }
};
