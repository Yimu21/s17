<template>
  <section>
    <h2 class="section-title">Gestión de Categorías</h2>
    <hr class="divider" />
    <p class="section-sub">Administra las categorías para clasificar los libros del inventario.</p>

    <div class="cat-layout">
      <!-- Form nueva categoría -->
      <div class="card cat-form-card">
        <h3 class="card-title">Nueva categoría</h3>
        <form @submit.prevent="handleSubmit">
          <div class="form-group">
            <label class="form-label">Nombre *</label>
            <input v-model="form.nombre" type="text" class="form-input" placeholder="Ej: Ciencia Ficción" required />
          </div>
          <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea v-model="form.descripcion" class="form-textarea" placeholder="Describe brevemente esta categoría…"></textarea>
          </div>
          <div v-if="error" class="error-msg">{{ error }}</div>
          <button type="submit" class="btn btn-primary full-btn" :disabled="submitting">
            <span v-if="submitting" class="spinner-sm"></span>
            <span v-else>✦</span>
            {{ submitting ? 'Guardando…' : 'Agregar categoría' }}
          </button>
        </form>
      </div>

      <!-- Lista de categorías -->
      <div class="cat-list-wrap">
        <div v-if="categorias.length === 0" class="empty-cats">
          <p>📂 No hay categorías aún.</p>
        </div>
        <ul v-else class="cat-list">
          <li v-for="cat in categorias" :key="cat.id" class="cat-item">
            <div class="cat-item-info">
              <span class="cat-name">{{ cat.nombre }}</span>
              <span v-if="cat.descripcion" class="cat-item-desc">{{ cat.descripcion }}</span>
            </div>
            <button class="btn btn-danger btn-sm" @click="eliminar(cat.id)">🗑</button>
          </li>
        </ul>
        <p class="cats-count text-muted">{{ categorias.length }} categoría(s) registrada(s)</p>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'GestionCategorias',
  emits: ['actualizar'],
  props: {
    categorias: { type: Array, default: () => [] },
  },
  data() {
    return {
      form: { nombre: '', descripcion: '' },
      submitting: false,
      error: '',
    };
  },
  methods: {
    async handleSubmit() {
      this.error = '';
      this.submitting = true;
      try {
        const res = await fetch('/api/categorias', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(this.form),
        });
        const data = await res.json();
        if (!res.ok) {
          this.error = data.errors?.nombre?.[0] || data.message || 'Error al guardar.';
          return;
        }
        this.form = { nombre: '', descripcion: '' };
        this.$emit('actualizar');
      } catch {
        this.error = 'Error de conexión.';
      } finally {
        this.submitting = false;
      }
    },
    async eliminar(id) {
      if (!confirm('¿Eliminar esta categoría? Los libros asociados también serán eliminados.')) return;
      await fetch(`/api/categorias/${id}`, { method: 'DELETE' });
      this.$emit('actualizar');
    },
  },
};
</script>

<style scoped>
.cat-layout { display: grid; grid-template-columns: 380px 1fr; gap: 2rem; align-items: start; }
@media (max-width: 760px) { .cat-layout { grid-template-columns: 1fr; } }
.cat-form-card { padding: 1.6rem; }
.card-title { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; font-weight: 700; margin-bottom: 1.2rem; }
.error-msg { color: #c0392b; font-size: .8rem; margin-bottom: .8rem; }
.full-btn { width: 100%; justify-content: center; }
.spinner-sm { width: 14px; height: 14px; border: 2px solid rgba(0,0,0,.2); border-top-color: var(--ink); border-radius: 50%; animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.empty-cats { text-align: center; padding: 3rem 1rem; color: var(--muted); font-size: 1rem; }
.cat-list { list-style: none; display: flex; flex-direction: column; gap: .7rem; }
.cat-item {
  display: flex; align-items: center; justify-content: space-between; gap: 1rem;
  background: #fffdf6; border: 1px solid var(--border); border-radius: var(--radius);
  padding: .8rem 1rem; transition: box-shadow .2s;
}
.cat-item:hover { box-shadow: 0 2px 12px rgba(13,10,0,.1); }
.cat-item-info { display: flex; flex-direction: column; gap: .2rem; flex: 1; }
.cat-name { font-weight: 500; font-size: .88rem; }
.cat-item-desc { color: var(--muted); font-size: .75rem; }
.cats-count { font-size: .75rem; margin-top: 1rem; text-align: right; }
.btn-sm { font-size: .72rem; padding: .4rem .8rem; flex-shrink: 0; }
</style>
