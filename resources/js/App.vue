<template>
  <v-app>
    <v-app-bar app color="primary" dark>
      <v-toolbar-title>Blog App</v-toolbar-title>
    </v-app-bar>

    <v-main>
      <v-container>
        <PostManager />
      </v-container>
    </v-main>
  </v-app>
</template>

<script>
import PostManager from './components/PostManager.vue'

export default {
  name: 'App',
  components: {
    PostManager
  }
}
</script>