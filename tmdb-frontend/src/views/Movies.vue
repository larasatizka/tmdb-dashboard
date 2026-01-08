<template>
  <div class="container py-4">
    <!-- HEADER -->
    <div class="mb-4">
      <h2 class="fw-bold">Movie Management</h2>
      <small v-if="lastSync" class="text-muted">
        Last Sync: {{ new Date(lastSync).toLocaleString() }}
      </small>
    </div>

    <!-- ACTION BAR -->
    <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
      <button class="btn btn-primary bg-gradient-primary" @click="sync">Sync TMDB</button>
      <button class="btn btn-success" @click="openCreate" style="background-color: #145a6e">+ Add Movie</button>

      <input
        v-model="search"
        @input="load"
        class="form-control w-auto ms-auto"
        placeholder="Search title..."
      />

      <select
        v-model="minRating"
        @change="load"
        class="form-select w-auto"
      >
        <option value="">All Rating</option>
        <option value="7">≥ 7</option>
        <option value="8">≥ 8</option>
      </select>
    </div>

    <!-- TABLE -->
    <div class="table-responsive shadow-sm">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th class="bg-gradient-primary text-white sortable" @click="sort('title')">
                Title
                <span v-if="sortBy === 'title'">
                    {{ sortDir === 'asc' ? '▲' : '▼' }}
                </span>
            </th>

            <th class="bg-gradient-primary text-white" @click="sort('release_date')">Release
                <span v-if="sortBy === 'release_date'">
                    {{ sortDir === 'asc' ? '▲' : '▼' }}
                </span>
            </th>
            <th class="bg-gradient-primary text-white">Genre</th>
            <th class="bg-gradient-primary text-white" @click="sort('rating')">Rating
                <span v-if="sortBy === 'rating'">
                    {{ sortDir === 'asc' ? '▲' : '▼' }}
                </span>
            </th>
            <th class="bg-gradient-primary text-white" @click="sort('updated_at')">Updated
                <span v-if="sortBy === 'updated_at'">
                    {{ sortDir === 'asc' ? '▲' : '▼' }}
                </span>
            </th>
            <th class="bg-gradient-primary text-white">Action</th>
        </tr>

        <!-- FILTER ROW -->
        <tr>
            <th>
            <input
                v-model="filters.title"
                @input="load"
                class="form-control form-control-sm"
                placeholder="Search"
            />
            </th>

            <th>
            <input type="date" v-model="filters.releaseFrom"
                @change="load" class="form-control form-control-sm" />
            <input type="date" v-model="filters.releaseTo"
                @change="load" class="form-control form-control-sm mt-1" />
            </th>

            <th>
            <select
            v-model="filters.genre"
            @change="load"
            class="form-select form-select-sm"
            >
            <option value="">All</option>
            <option v-for="g in genres" :key="g.id" :value="g.name">
                {{ g.name }}
            </option>
            </select>

            </th>

            <th>
            <input type="number" v-model="filters.ratingMin"
                @input="load" placeholder="Min"
                class="form-control form-control-sm" />
            <input type="number" v-model="filters.ratingMax"
                @input="load" placeholder="Max"
                class="form-control form-control-sm mt-1" />
            </th>

            <th></th>
            <th></th>
        </tr>
        </thead>


        <tbody>
          <tr v-for="m in movies" :key="m.id">
            <td class="fw-semibold">{{ m.title }}</td>
            <td>{{ formatDate(m.release_date) }}</td>
            <td>
              <span 
                v-for="(g, i) in m.genre"
                :key="i"
                class="badge me-1 text-dark" style="background-color: #74c0c9"
              >
                {{ g }}
              </span>
            </td>
            <td>{{ m.rating }}</td>
            <td>{{ formatDateTime(m.updated_at) }}</td>
            <td>
              <button class="btn btn-sm btn-warning me-1 text-white" @click="edit(m)" style="background-color: #145a6e">
                Edit
              </button>
              <button class="btn btn-sm btn-danger" @click="remove(m.id)">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- MODAL FORM -->
    <div class="modal fade show d-block" v-if="showForm">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              {{ form.id ? 'Edit Movie' : 'Add Movie' }}
            </h5>
            <button class="btn-close" @click="cancel"></button>
          </div>

          <div class="modal-body">
            <div class="mb-2">
              <label class="form-label">Title</label>
              <input v-model="form.title" class="form-control" />
            </div>

            <div class="mb-2">
              <label class="form-label">Release Date</label>
              <input type="date" v-model="form.release_date" class="form-control" />
            </div>

            <div class="mb-2">
              <label class="form-label">Genre</label>
                <Multiselect
                    v-model="form.genreText"
                    :options="genres.map(g => g.name)"
                    :multiple="true"
                    :close-on-select="false"
                    placeholder="Select genres"
                ></Multiselect>

            </div>

            <div class="mb-2">
              <label class="form-label">Rating</label>
              <input
                type="number"
                step="0.1"
                v-model="form.rating"
                class="form-control"
              />
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="cancel">Cancel</button>
            <button class="btn btn-primary" @click="save">Save</button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL BACKDROP -->
    <div class="modal-backdrop fade show" v-if="showForm"></div>
    </div>
        <div v-if="loading" class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50" style="z-index: 1050;">
        <div class="spinner-border text-light" role="status"></div>
    </div>
</template>

<script>
import api from '../services/api'
import Multiselect from 'vue-multiselect'
import 'vue-multiselect/dist/vue-multiselect.min.css'

export default {
    components: {
        Multiselect
    },
  data() {
    return {
      movies: [],
      genres: [],
      lastSync: null,
      search: '',
      minRating: '',
      sortBy: 'updated_at',
      sortDir: 'desc',
      showForm: false,
      loading: false,
      form: {
        id: null,
        title: '',
        release_date: '',
        genreText: [],
        rating: ''
      },
      filters: {
        title: '',
        genres: [],
        ratingMin: '',
        ratingMax: '',
        releaseFrom: '',
        releaseTo: ''
        }
    }
  },
  mounted() {
    this.load()
    this.getLastSync()
    this.loadGenres()
  },
  methods: {
    load() {
        api.get('/movies', {
            params: {
            title: this.filters.title,
            genre: this.filters.genre,
            rating_min: this.filters.ratingMin,
            rating_max: this.filters.ratingMax,
            release_from: this.filters.releaseFrom,
            release_to: this.filters.releaseTo,
            sort_by: this.sortBy,
            sort_dir: this.sortDir,
            search: this.search,
            rating: this.minRating,
            }
        }).then(res => {
            this.movies = res.data
        })
    },
    sort(field) {
      this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc'
      this.sortBy = field
      this.load()
    },
    getLastSync() {
      api.get('/sync/last').then(res => {
        this.lastSync = res.data?.last_synced_at
      })
    },
    sync() {
        this.loading = true
      api.post('/movies/sync').then(() => {
        this.load()
        this.getLastSync()
        this.loading = false
      })
    },
    openCreate() {
      this.resetForm()
      this.showForm = true
    },
    edit(movie) {
      this.form = {
        id: movie.id,
        title: movie.title,
        release_date: movie.release_date?.substring(0, 10),
        genreText: movie.genre ?? [],
        rating: movie.rating
      }
      this.showForm = true
    },
    save() {
        this.loading = true

      const payload = {
        title: this.form.title,
        release_date: this.form.release_date,
        genre: this.form.genreText,
        rating: this.form.rating
      }

      const req = this.form.id
        ? api.put(`/movies/${this.form.id}`, payload)
        : api.post('/movies', payload)

        req.then(() => {
            this.load()
            this.cancel()
            this.loading = false
        })
    },
    remove(id) {
        this.loading = true
      if (confirm('Delete this movie?')) {
        api.delete(`/movies/${id}`).then(() => {
            this.load()
            this.loading = false
        })
      }
    },
    cancel() {
      this.showForm = false
      this.resetForm()
    },
    resetForm() {
      this.form = {
        id: null,
        title: '',
        release_date: '',
        genreText: '',
        rating: ''
      }
    },
    computed: {
        genreOptions() {
            const set = new Set()
            this.movies.forEach(m => {
            m.genre?.forEach(g => set.add(g))
            })
            return Array.from(set).sort()
        }
    },
    loadGenres() {
        api.get('/genres').then(res => {
            this.genres = res.data
        })
    },
    formatDateTime(date) {
        if (!date) return '-'

        const d = new Date(date)

        const day = String(d.getDate()).padStart(2, '0')
        const month = String(d.getMonth() + 1).padStart(2, '0')
        const year = d.getFullYear()

        const hours = String(d.getHours()).padStart(2, '0')
        const minutes = String(d.getMinutes()).padStart(2, '0')
        const seconds = String(d.getSeconds()).padStart(2, '0')

        return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`
    },
    formatDate(date) {
        if (!date) return '-'

        const d = new Date(date)

        const day = String(d.getDate()).padStart(2, '0')
        const month = String(d.getMonth() + 1).padStart(2, '0')
        const year = d.getFullYear()

        return `${day}-${month}-${year}`
    }
  }
}
</script>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: white;
    }
</style>
