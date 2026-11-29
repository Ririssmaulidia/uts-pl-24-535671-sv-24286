<script setup>
import { ref, onMounted } from 'vue'
import http from '../api/http'

const categories = ['Makan', 'Transport', 'Kuliah', 'Hiburan', 'Lainnya']

const now = new Date()
const defaultMonth = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`

const form = ref({ category: 'Makan', month: defaultMonth, limit_amount: '' })
const month = ref(defaultMonth)
const items = ref([])
const errors = ref({})
const message = ref('')

const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID')

async function loadStatus() {
  const { data } = await http.get(`/budgets/${month.value}`)
  items.value = data.data
}

async function save() {
  errors.value = {}
  message.value = ''
  try {
    const { status } = await http.put('/budgets', {
      ...form.value,
      limit_amount: Number(form.value.limit_amount),
    })
    message.value = status === 201 ? 'Anggaran berhasil dibuat.' : 'Anggaran berhasil diubah.'
    month.value = form.value.month
    await loadStatus()
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors || {}
    } else {
      message.value = 'Terjadi kesalahan. Coba lagi.'
    }
  }
}

onMounted(loadStatus)
</script>

<template>
  <div class="card">
    <h2>Anggaran Bulanan</h2>

    <p v-if="message">{{ message }}</p>

    <label>Kategori</label>
    <select v-model="form.category">
      <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
    </select>
    <small v-if="errors.category">{{ errors.category[0] }}</small>

    <label>Bulan</label>
    <input type="month" v-model="form.month" />
    <small v-if="errors.month">{{ errors.month[0] }}</small>

    <label>Batas (Rp)</label>
    <input type="number" v-model="form.limit_amount" min="1" />
    <small v-if="errors.limit_amount">{{ errors.limit_amount[0] }}</small>

    <button @click="save">Simpan Anggaran</button>
  </div>

  <div class="card">
    <h2>Status Anggaran {{ month }}</h2>
    <p v-if="items.length === 0">Belum ada anggaran untuk bulan ini.</p>
    <ul>
      <li v-for="b in items" :key="b.category">
        <strong>{{ b.category }}</strong>:
        terpakai {{ rupiah(b.spent) }} dari {{ rupiah(b.limit_amount) }},
        sisa {{ rupiah(b.remaining) }}
        <span :style="{ color: b.status === 'exceeded' ? 'red' : 'green' }">
          ({{ b.status === 'exceeded' ? 'MELEBIHI BATAS' : 'AMAN' }})
        </span>
      </li>
    </ul>
  </div>
</template>