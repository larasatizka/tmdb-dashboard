<template>
  <div class="container py-4">

     <!-- SUMMARY -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm p-3 mb-4">
                <h6 class="fw-semibold mb-3 text-primary">
                <i class="bi bi-calendar-range me-1"></i>
                Filter by Date
                </h6>

                <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-muted">From</label>
                    <input type="date" v-model="from" class="form-control" />
                </div>

                <div class="col-md-5">
                    <label class="form-label small text-muted">To</label>
                    <input type="date" v-model="to" class="form-control" />
                </div>

                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary bg-gradient-primary" @click="load">
                    <i class="bi bi-funnel-fill me-1"></i>
                    Apply Filter
                    </button>
                </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white shadow-sm text-center p-3">
                <h6 class="opacity-75">Total Movies</h6>
                <h2 class="fw-bold">{{ summary.total_movies }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white shadow-sm text-center p-3">
                <h6 class="opacity-75">Average Rating</h6>
                <h2 class="fw-bold">{{ summary.avg_rating }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white shadow-sm text-center p-3">
                <h6 class="opacity-75">Top Genre</h6>
                <h2 class="fw-bold">{{ summary.top_genre }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-gradient-primary text-white shadow-sm text-center p-3">
                <h6 class="opacity-75">Latest Movie</h6>
                <h2 class="fw-bold">{{ summary.latest_movie }}</h2>
            </div>
        </div>
    </div>

    <div class="row">
      <!-- PIE -->
      <div class="col-md-5">
        <div class="card shadow-sm p-3 h-100 d-flex flex-column">
          <h6 class="fw-semibold mb-2">Top Genres</h6>
          <div class="chart-wrapper flex-grow-1">
            <canvas ref="pie"></canvas>
          </div>
        </div>
      </div>

      <!-- COLUMN -->
      <div class="col-md-7">
        <div class="card shadow-sm p-3 h-100 d-flex flex-column">
          <h6 class="fw-semibold mb-2">Movies per Date</h6>
          <div class="chart-wrapper flex-grow-1">
            <canvas ref="bar"></canvas>
          </div>
        </div>
      </div>

      <div class="card shadow-sm p-3 mt-4">
        <h6 class="fw-semibold">Average Rating Trend</h6>
        <canvas ref="line"></canvas>
    </div>
    </div>
  </div>

    <div v-if="loading" class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50" style="z-index: 1050;">
        <div class="spinner-border text-light" role="status"></div>
    </div>
</template>

<script>
import api from '../services/api'
import Chart from 'chart.js/auto'

export default {
  data() {
    return {
      from: new Date(new Date().setMonth(new Date().getMonth() - 1))
        .toISOString().slice(0, 10),
      to: new Date().toISOString().slice(0, 10),
      pieChart: null,
      barChart: null,
      loading: false,
      summary: {
        total_movies: 0,
        avg_rating: 0
    },
    }
  },
  mounted() {
    this.load()
  },
  methods: {
    load() {
        this.loading = true // mulai loader

        api.get('/dashboard/stats', {
            params: { from: this.from, to: this.to }
        })
        .then(res => {
            // update data
            this.summary = res.data.summary
            this.renderPie(res.data.genres)
            this.renderBar(res.data.dates)
            this.renderLine(res.data.rating_trend)
        })
        .catch(err => {
            console.error(err)
            // bisa tampilkan alert atau toast error di sini
        })
        .finally(() => {
            this.loading = false // stop loader
        })
    },
    renderPie(data) {
        // Destroy chart lama jika ada
        if (this.pieChart) this.pieChart.destroy()

        this.pieChart = new Chart(this.$refs.pie, {
            type: 'pie',
            data: {
            labels: data.map(d => d.label),
            datasets: [{
                data: data.map(d => d.value),
                backgroundColor: [
                '#1b9aaa',
                '#74c0c9',
                '#145a6e',
                '#0d3b46',
                '#cfe8ec'
                ],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
            },
            options: {
            plugins: {
                legend: {
                position: 'top',
                labels: {
                    color: '#0d3b46',
                    font: { weight: '600' }
                }
                },
                tooltip: {
                backgroundColor: '#0d3b46',
                titleColor: '#fff',
                bodyColor: '#fff'
                }
            }
            }
        })
    },
    renderBar(data) {
        // Hapus chart lama jika ada
        if (this.barChart) this.barChart.destroy()

        const ctx = this.$refs.bar.getContext('2d')

        // Buat gradient warna bar (opsional, tapi cakep)
        const gradient = ctx.createLinearGradient(0, 0, 0, 400)
        gradient.addColorStop(0, '#1b9aaa')
        gradient.addColorStop(1, '#0d3b46')

        this.barChart = new Chart(this.$refs.bar, {
            type: 'bar',
            data: {
            labels: data.map(d => d.date),
            datasets: [{
                label: 'Movies',
                data: data.map(d => d.total),
                backgroundColor: gradient,
                borderColor: '#1b9aaa',
                borderWidth: 2,
                borderRadius: 8
            }]
            },
            options: {
            scales: {
                x: {
                ticks: {
                    color: '#145a6e'
                },
                grid: {
                    display: false
                }
                },
                y: {
                ticks: {
                    color: '#145a6e'
                },
                grid: {
                    color: '#e6f2f4'
                }
                }
            },
            plugins: {
                legend: {
                labels: {
                    color: '#0d3b46'
                }
                },
                tooltip: {
                backgroundColor: '#0d3b46',
                titleColor: '#fff',
                bodyColor: '#fff'
                }
            }
            }
        })
    },
    renderLine(data) {
        // Destroy chart lama jika ada
        if (this.lineChart) this.lineChart.destroy()

        const ctx = this.$refs.line.getContext('2d')

        // Buat gradient untuk garis bawah line (fill area)
        const gradientFill = ctx.createLinearGradient(0, 0, 0, 300)
        gradientFill.addColorStop(0, 'rgba(27, 154, 170, 0.4)')
        gradientFill.addColorStop(1, 'rgba(13, 59, 70, 0.1)')

        this.lineChart = new Chart(this.$refs.line, {
            type: 'line',
            data: {
            labels: data.map(d => d.month),
            datasets: [{
                label: 'Avg Rating',
                data: data.map(d => d.avg_rating),
                borderColor: '#1b9aaa',
                backgroundColor: gradientFill,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#0d3b46',
                pointBorderColor: '#1b9aaa',
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 3,
            }]
            },
            options: {
            scales: {
                x: {
                ticks: {
                    color: '#145a6e'
                },
                grid: {
                    display: false
                }
                },
                y: {
                ticks: {
                    color: '#145a6e'
                },
                grid: {
                    color: '#e6f2f4'
                },
                beginAtZero: true,
                max: 10 // asumsi rating max 10
                }
            },
            plugins: {
                legend: {
                labels: {
                    color: '#0d3b46',
                    font: { weight: '600' }
                }
                },
                tooltip: {
                backgroundColor: '#0d3b46',
                titleColor: '#fff',
                bodyColor: '#fff'
                }
            }
            }
        })
    }
  }
}
</script>
<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,.15);
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: white;
    }

</style>
