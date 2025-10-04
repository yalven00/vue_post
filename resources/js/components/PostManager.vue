<template>
  <div>
    <v-dialog v-model="dialog" max-width="600px">
      <v-card>
        <v-card-title>
          <span class="text-h5">{{ formTitle }}</span>
        </v-card-title>

        <v-card-text>
          <v-container>
            <v-form ref="form" v-model="valid">
              <v-text-field
                v-model="editedItem.title"
                label="Title"
                :rules="[v => !!v || 'Title is required']"
                required
              ></v-text-field>

              <v-textarea
                v-model="editedItem.content"
                label="Content"
                :rules="[v => !!v || 'Content is required']"
                required
              ></v-textarea>
            </v-form>
          </v-container>
        </v-card-text>

        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close">Cancel</v-btn>
          <v-btn color="blue darken-1" text @click="save" :disabled="!valid">Save</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    <v-btn color="primary" dark class="mb-4" @click="createItem">
      <v-icon left>mdi-plus</v-icon>
      New Post
    </v-btn>

    <v-data-table
      :headers="headers"
      :items="posts"
      :loading="loading"
      class="elevation-1"
    >
      <template v-slot:item.actions="{ item }">
        <v-icon small class="mr-2" @click="editItem(item)">
          mdi-pencil
        </v-icon>
        <v-icon small @click="deleteItem(item)">
          mdi-delete
        </v-icon>
      </template>
    </v-data-table>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'PostManager',
  data: () => ({
    dialog: false,
    valid: false,
    loading: false,
    posts: [],
    headers: [
      { text: 'ID', value: 'id' },
      { text: 'Title', value: 'title' },
      { text: 'Content', value: 'content' },
      { text: 'Created', value: 'created_at' },
      { text: 'Actions', value: 'actions', sortable: false }
    ],
    editedIndex: -1,
    editedItem: {
      title: '',
      content: ''
    },
    defaultItem: {
      title: '',
      content: ''
    }
  }),

  computed: {
    formTitle() {
      return this.editedIndex === -1 ? 'New Post' : 'Edit Post'
    }
  },

  watch: {
    dialog(val) {
      val || this.close()
    }
  },

  mounted() {
    this.fetchPosts()
  },

  methods: {
    async fetchPosts() {
      this.loading = true
      try {
        const response = await axios.get('index')
        this.posts = response.data
      } catch (error) {
        console.error('Error fetching posts:', error)
      } finally {
        this.loading = false
      }
    },

    createItem() {
      this.editedItem = Object.assign({}, this.defaultItem)
      this.editedIndex = -1
      this.dialog = true
      this.$nextTick(() => {
        this.$refs.form.resetValidation()
      })
    },

    editItem(item) {
      this.editedIndex = this.posts.indexOf(item)
      this.editedItem = Object.assign({}, item)
      this.dialog = true
    },

    async deleteItem(item) {
      if (confirm('Are you sure you want to delete this post?')) {
        try {
          await axios.delete(`destroy/${item.id}`)
          this.fetchPosts()
        } catch (error) {
          console.error('Error deleting post:', error)
        }
      }
    },

    close() {
      this.dialog = false
      this.$nextTick(() => {
        this.editedItem = Object.assign({}, this.defaultItem)
        this.editedIndex = -1
      })
    },

    async save() {
      if (!this.$refs.form.validate()) return

      try {
        if (this.editedIndex > -1) {
          // Update
          await axios.post(`/update/${this.editedItem.id}`, this.editedItem)
        } else {
          // Create
          await axios.post('/store', this.editedItem)
        }
        
        this.fetchPosts()
        this.close()
      } catch (error) {
        console.error('Error saving post:', error)
      }
    }
  }
}
</script>