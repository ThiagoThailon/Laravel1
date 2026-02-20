<script setup>

import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    titulo: '',
    descricao: '',
});

function submit() {
    form.post('/tarefas');
    form.reset();
}
</script>


<template>

    <form @submit.prevent="submit">
        <label for="titulo">Titulo</label>
        <input type="text"  id="titulo" v-model="form.titulo"  >
        <label for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao" v-model="form.descricao">Descrição</textarea>
        <button type="submit">Enviar</button>

    </form>

</template>
