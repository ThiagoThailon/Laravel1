<script setup>

import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    titulo: '',
   
});

function submit() {
    form.post('/criar-tarefa', {
        onSuccess: () => {
            form.reset();
            
        },
    });
    
}
</script>


<template>

    <div class="h-70 w-125 bg-slate-50  border border-gray-300 rounded-lg shadow-md">
        
            <form @submit.prevent="submit" class="flex flex-col gap-3 p-10  text-black">
               
                <h1 class="font-bold text-3xl text-center">Lista de Tarefas</h1>
                <label for="titulo" class="font-bold">Titulo</label>
                
                <input type="text"  id="titulo" v-model="form.titulo" maxlength="30" placeholder="Digite a tarefa que precisa ser feita"
                class="rounded border border-gray-300 p-2 focus:border-blue-500 focus:outline-none" required>
        
                
        
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Cadastrar</button>
        
            </form>
    </div>
</template>
