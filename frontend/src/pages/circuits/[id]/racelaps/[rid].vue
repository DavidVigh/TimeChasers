<template>
  <BaseLayout>
    <div v-if="!loading">
      <h1 class="text-center mt-10 text-2xl md:text-4xl font-bold">
        {{ racelap.user.name }}'s racelap 
        <span class="hidden md:inline"> - </span>
        <span class="block md:text-4xl mt-2 md:inline">Time: {{ racelap.time }}</span>
        <span class="block text-xl md:text-2xl mt-2">
          {{ formatDate(racelap.date) }}
        </span>
      </h1>
      <div class="ml-8 my-10 text-center md:text-start">
        <RouterLink :to="{ name: '/circuits/[id]/', params: { id: this.$route.params.id } }"
          class="px-4 py-2 bg-gray-700 font-bold text-white rounded-lg hover:bg-gray-800">
          ← Back to the Circuit
        </RouterLink>
      </div>
      <article class="grid grid-cols-1 lg:grid-cols-2 justify-between gap-8 md:gap-x-16 mt-8">

        <!-- Car Details Section -->
        <div v-if="racelap.car" class="rounded-md bg-teal-950 p-5 w-full md:w-11/12 mx-auto">
          <h3 class="text-xl md:text-2xl ps-3">Car details</h3>
          <div class="p-3 grid grid-cols-1 md:grid-cols-2 gap-8 text-base md:text-sm xxl:text-lg">
            <ul>
              <li class="flex justify-between space-x-4 py-2">
                <span>Manufacturer:</span>
                <span>{{ racelap.car.name }}</span>
              </li>
              <li class="flex justify-between space-x-4 py-2">
                <span>Gearbox:</span>
                <span>{{ racelap.car.gearbox }}</span>
              </li>
              <li class="flex justify-between space-x-4 py-2">
                <span>Fuel type:</span>
                <span>{{ racelap.car.fuel_type }}</span>
              </li>
            </ul>
            <ul>
              <li class="flex justify-between space-x-4 py-2">
                <span>Weight:</span>
                <span>{{ racelap.car.weight }} kg</span>
              </li>
              <li class="flex justify-between space-x-4 py-2">
                <span>Power:</span>
                <span>{{ racelap.car.power_kw }}Kw/{{ racelap.car.power_hp }} HP</span>
              </li>
              <li class="flex justify-between space-x-4 py-2">
                <span>Drivetrain:</span>
                <span>{{ racelap.car.drivetrain }}</span>
              </li>
            </ul>
          </div>
        </div>

        <div v-else class="rounded-md bg-teal-950 p-5 w-full md:w-11/12 mx-auto grid grid-rows-2">
          <h3 class="text-xl md:text-2xl ps-3">Car details</h3>
          <p class="text-center text-lg md:text-2xl">Details not given</p>
        </div>


        <!-- Environment Details Section -->
        <div v-if="this.racelap.weather" class="rounded-md bg-emerald-950 p-5 w-full md:w-11/12 mx-auto">
          <h3 class="text-xl md:text-2xl ps-3">Environment details</h3>
          <div class="p-3 grid grid-cols-1 md:grid-cols-2 gap-8 text-base md:text-sm xxl:text-lg">
            <ul>
              <li class="flex justify-between space-x-4 py-4">
                <span>Daytime:</span>
                <span>{{ this.racelap.weather.daytime }}</span>
              </li>
              <li class="flex justify-between space-x-4 py-4">
                <span>Humidity:</span>
                <span>{{ this.racelap.weather.humidity }}</span>
              </li>
            </ul>
            <ul>
              <li class="flex justify-between space-x-4 py-4">
                <span>Wind Speed:</span>
                <span>{{ parseFloat(this.racelap.weather.wind_speed).toFixed(2) }} km/h</span>
              </li>
              <li class="flex justify-between space-x-4 py-4">
                <span>Precipitation:</span>
                <span>{{ this.racelap.weather.precipitation }}</span>
              </li>
            </ul>
          </div>
        </div>
        <div v-else class="rounded-md bg-teal-950 p-5 w-full md:w-11/12 mx-auto grid grid-rows-2">
          <h3 class="text-xl md:text-2xl ps-3">Environment details</h3>
          <p class="text-center text-lg md:text-2xl">No data avaliable.</p>
        </div>

        <!--YOUTUBE VIDEO-->
        <div v-if="this.videoData.type == 'youtube'" class="rounded-md bg-emerald-950 p-5 w-full md:w-11/12 mx-auto">
          <h3 class="text-xl md:text-2xl ps-3 mb-4">Youtube video</h3>
          <iframe class="w-full h-64 md:h-96 px-5 py-2" :src="this.videoData.src" title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <!--TIKTOK VIDEO-->
        <div v-if="this.videoData.type == 'tiktok'" class="rounded-md hidden sm:block bg-emerald-950 p-5 w-full md:w-11/12 mx-auto">
          <h3 class="text-xl md:text-2xl ps-3 mb-4">Tiktok video</h3>
          <iframe class="w-full sm:w-4/5 xl:w-2/3 mx-auto" :src="this.videoData.src" title="TikTok video player"
            style="height: auto; min-height: 600px;" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
      </article>

      <div class="mt-10">
        <h2 class="text-2xl font-bold mb-4 text-white">Comments ({{ countComments }})</h2>

        <FormKit v-if="user" type="form" messages-class="hidden" @submit="addComment" :actions="false" outer-class="mt-6">
          <FormKit type="textarea" v-model="newComment" name="text" label="Add a comment"
            placeholder="Write your comment here..." rows="3"
            input-class="w-full p-3 bg-gray-800 text-white rounded-lg border border-gray-600 focus:border-gray-500 focus:ring-1 focus:ring-gray-500 resize-none"
            label-class="block text-white mb-2 font-medium" />
          <FormKit type="submit" label="Post Comment" :disabled="newComment.trim() === '' || !user"
            input-class="mt-3 px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors duration-200 font-medium disabled:bg-gray-600" />
        </FormKit>

        <div v-if="racelap.comments" class="mt-4">
          <div v-for="comment in racelap.comments" :key="comment.id" class="mb-4 p-4 bg-gray-800 rounded-lg">
            <div class="flex items-start space-x-4">

              <img v-if="comment.user.image == null" :src="avatarUrl(comment.user.name)" alt="User Avatar" class="w-10 h-10 rounded-full">
              <img v-else :src="`data:${comment.user.image.type};base64,${comment.user.image.image}`" alt="User Avatar" class="w-10 h-10 rounded-full object-cover">
              
              <div v-if="editCommentID !== comment.id" class="flex-1">
                <div class="flex items-center justify-between">
                  <div>
                    <RouterLink :to="{ name: '/users/[id]/', params:{id: comment.user.id} }" class="font-bold text-white">{{ comment.user.name }}</RouterLink>
                    <p class="text-sm text-gray-400">{{ comment.created_at }}</p>
                  </div>

                  <div v-if="user && (comment.user.id === user.id ||user.role == 'admin')" class="relative">
                    <button @click="toggleMenu(comment.id)" class="text-gray-400 hover:text-white focus:outline-none">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                      </svg>
                    </button>

                    <div v-if="activeMenu === comment.id"
                      class="absolute right-0 mt-2 w-48 bg-gray-700 rounded-lg shadow-lg z-10 border border-gray-600">
                      <button @click="editComment(comment.id, comment.text)"
                        class="block w-full px-4 py-2 text-sm text-white hover:bg-gray-600 rounded-t-lg"
                        v-if="user && user.id == comment.user.id">
                        Modify
                      </button>
                      <button @click="deleteComment(comment.id)"
                        class="block w-full px-4 py-2 text-sm text-red-500 hover:bg-gray-600 rounded-b-lg">
                        Delete
                      </button>
                    </div>
                  </div>
                </div>

                <p class="mt-2 text-gray-300" style="word-break: break-word">{{ comment.text }}</p>

                <div class="flex items-center space-x-4 mt-3">
                  <button @click="reaction(comment.id, 'like')" class="flex items-center"
                    :class="comment.isLiked ? 'hover:text-gray-400 text-blue-500' : 'text-gray-400 hover:text-blue-500'">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                      <path
                        d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z" />
                    </svg>
                    <span class="ml-1 text-sm">{{ comment.likes }}</span>
                  </button>

                  <button @click="reaction(comment.id, 'dislike')" class="flex items-center"
                    :class="comment.isDisliked ? 'hover:text-gray-400 text-red-500' : 'text-gray-400 hover:text-red-500'">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                      <path
                        d="M15 3H6c-.83 0-1.54.5-1.84 1.22l-3.02 7.05c-.09.23-.14.47-.14.73v2c0 1.1.9 2 2 2h6.31l-.95 4.57-.03.32c0 .41.17.79.44 1.06L9.83 23l6.59-6.59c.36-.36.58-.86.58-1.41V5c0-1.1-.9-2-2-2zm4 0v12h4V3h-4z" />
                    </svg>
                    <span class="ml-1 text-sm">{{ comment.dislikes }}</span>
                  </button>
                </div>

              </div>
              <div v-else class="w-full">
                <FormKit type="form" messages-class="hidden" @submit="saveComment" :actions="false">
                  <FormKit type="textarea" v-model="editCommentText" name="text" rows="3"
                    input-class="w-full p-3 bg-gray-800 text-white rounded-lg border border-gray-600 focus:border-gray-500 focus:ring-1 focus:ring-gray-500 resize-none" />

                  <div class="flex gap-3 mt-3">
                    <FormKit type="submit" :disabled="editCommentText.trim() === ''" label="Save"
                      input-class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium disabled:bg-gray-600 disabled:opacity-75 transition-colors duration-200" />
                    <button @click="cancelComment"
                      class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                      Cancel
                    </button>
                  </div>
                </FormKit>
              </div>
            </div>
          </div>
        </div>

        <div v-else>
          <p class="text-gray-400 italic">No comments yet. Be the first to comment!</p>
        </div>
      </div>

    </div>
    <Loading v-else/>
  </BaseLayout>
</template>

<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { http } from '@utils/http.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'
import { mapState } from 'pinia'
import Loading from '@components/Loading.vue'

export default {
  data() {
    return {
      racelap: null,
      loading: true,
      newComment: '',
      activeMenu: null,
      editCommentID: null,
      editCommentText: '',
      videoData: {
        type: null,
        src: null
      }
    }
  },
  components: {
    BaseLayout,
    Loading
  },
  methods: {
    async addComment(data) {
      data.user_id = this.user.id
      data.racelap_id = this.racelap.id
      this.newComment = ''
      try {
        const resp = await http.post(`/comments`, data, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
        })
        this.racelap.comments.unshift(resp.data.data)
      } catch {
        console.error("Error! Could not post the comment.");
      }
    },
    async deleteComment(commentId) {
      try {
        await http.delete(`/comments/${commentId}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
        });
        this.racelap.comments = this.racelap.comments.filter(comment => comment.id !== commentId);
        this.activeMenu = null
      } catch (error) {
        console.error("Error! Could not delete the comment.");
      }
    },
    editComment(commentId, commentText) {
      this.editCommentID = commentId
      this.editCommentText = commentText
      this.activeMenu = null
    },
    async saveComment(comment) {
      try {
        const resp = await http.post(`/comments/${this.editCommentID}?_method=PUT`, comment, {
          headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
        })
        this.racelap.comments.find(x => x.id == resp.data.data.id).text = resp.data.data.text
        this.cancelComment()
      } catch (error) {
        console.error("Error! Could not edit the comment.");
      }
    },
    cancelComment() {
      this.editCommentID = null
      this.editCommentText = ''
    },
    toggleMenu(commentId) {
      this.activeMenu = this.activeMenu === commentId ? null : commentId;
    },
    avatarUrl(name) {
      return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}`
    },
    async reaction(commentId, type) {
      try {
        const resp = await http.post(`/comments/${commentId}/reactions`, { type }, { headers: { Authorization: `Bearer ${localStorage.getItem('token')}` } })
        const comment = this.racelap.comments.find(x => x.id == commentId)
        comment.likes = resp.data.data.likes
        comment.dislikes = resp.data.data.dislikes
        comment.isLiked = resp.data.data.isLiked
        comment.isDisliked = resp.data.data.isDisliked
      } catch (error) {
        console.error("Error! Could not react to the comment.", error);
      }

    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }
  },
  computed: {
    ...mapState(useAuthStore, ["user"]),
    embedUrl() {
      if (!this.racelap || !this.racelap.video) return '';

      const videoUrl = this.racelap.video;

      // Check if the URL is a YouTube video
      if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
        const videoId =
          videoUrl.split('v=')[1]?.split('&')[0] || videoUrl.split('/').pop();
        return { type: 'youtube', src: `https://www.youtube.com/embed/${videoId}` };
      }

      // Check if the URL is a TikTok video
      if (videoUrl.includes('tiktok.com')) {
        const videoId = videoUrl.split('/video/')[1]?.split('?')[0];
        return { type: 'tiktok', src: `https://www.tiktok.com/embed/${videoId}` };
      }

      // Default case
      return { type: 'unknown', src: videoUrl };
    },
    countComments() {
      return this.racelap.comments.length;
    }
  },
  async mounted() {
    const token = localStorage.getItem('token');
    const headers = token ? { Authorization: `Bearer ${token}` } : {};

    try {
      const resp = await http.get(`/circuits/${this.$route.params.id}/racelaps/${this.$route.params.rid}`, { headers });
      this.racelap = resp.data.data;
      let weatherR = null;
      try {
        weatherR = await http.get(`/racelaps/${this.$route.params.rid}/weather`);
      } catch (error) {
        console.log("Error fetching weather data");
      }

      if (weatherR) {
        Object.assign(this.racelap, { weather: weatherR.data.data });
      }

      this.videoData = this.embedUrl;

      this.loading = false;
    } catch {
      console.log("Error! Could not reach the API.")
    }
  }
}
</script>