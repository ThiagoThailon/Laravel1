<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    tarefas: Array
});
</script>



<template>
   
<div v-for="tarefa in tarefas" :key="tarefa.id">
    <h1 class="text-2xl font-bold">{{ tarefa.titulo }} Tarefas</h1>
     
</div>

</template>