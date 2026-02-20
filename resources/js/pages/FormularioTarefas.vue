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

    <form @submit.prevent="submit">
        <label for="titulo">Titulo</label>
        <input type="text"  id="titulo" v-model="form.titulo" maxlength="30"  >
        

        <button type="submit">Enviar</button>

    </form>

</template>
