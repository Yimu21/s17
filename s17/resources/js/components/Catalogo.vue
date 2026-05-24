<template>
  <section>
    <div class="cat-header">
      <div>
        <h2 class="section-title">Catálogo de Libros</h2>
        <hr class="divider" />
        <p class="section-sub">{{ libros.length }} títulos en inventario</p>
      </div>
      <div class="filter-wrap">
        <label class="form-label">Filtrar por categoría</label>
        <select v-model="filtroCategoria" class="form-select filter-select">
          <option value="">— Todas —</option>
          <option v-for="cat in categoriasUnicas" :key="cat" :value="cat">{{ cat }}</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="loading-wrap">
      <span class="spinner"></span>
      <p class="text-muted">Cargando inventario…</p>
    </div>

    <div v-else-if="librosFiltrados.length === 0" class="empty-state">
      <p class="empty-icon">📖</p>
      <p class="empty-msg">No hay libros registrados aún.</p>
      <p class="text-muted">Usa la pestaña "Registrar Libro" para agregar el primero.</p>
    </div>

    <div v-else class="books-grid">
      <article v-for="libro in librosFiltrados" :key="libro.id" class="book-card">
        <div class="book-cover">
          <img v-if="libro.imagen_portada" :src="libro.imagen_portada" :alt="libro.nombre" class="cover-img" />
          <div v-else class="cover-placeholder"><span>📚</span></div>
          <span v-if="libro.categoria" class="cover-badge">{{ libro.categoria.nombre }}</span>
        </div>
        <div class="book-info">
          <h3 class="book-title">{{ libro.nombre }}</h3>
          <p class="book-autor">{{ libro.autor }}</p>
          <ul class="book-meta">
            <li><span class="meta-label">Editorial</span><span>{{ libro.editorial }}</span></li>
            <li><span class="meta-label">Edición</span><span>{{ libro.edicion }}</span></li>
            <li><span class="meta-label">Lanzamiento</span><span>{{ libro.fecha_lanzamiento }}</span></li>
            <li v-if="libro.categoria">
              <span class="meta-label">Categoría</span>
              <span class="badge">{{ libro.categoria.nombre }}</span>
            </li>
          </ul>
          <p v-if="libro.categoria && libro.categoria.descripcion" class="cat-desc">
            {{ libro.categoria.descripcion }}
          </p>
          <div class="book-actions">
            <button class="btn btn-danger btn-sm" @click="$emit('eliminar', libro.id)">🗑 Eliminar</button>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>

<script>
export default {
  name: 'Catalogo',
  emits: ['eliminar'],
  props: {
    libros:  { type: Array,   default: () => [] },
    loading: { type: Boolean, default: false },
  },
  data() { return { filtroCategoria: '' }; },
  computed: {
    categoriasUnicas() {
      const names = this.libros.filter(l => l.categoria).map(l => l.categoria.nombre);
      return [...new Set(names)].sort();
    },
    librosFiltrados() {
      if (!this.filtroCategoria) return this.libros;
      return this.libros.filter(l => l.categoria && l.categoria.nombre === this.filtroCategoria);
    },
  },
};
</script>

<style scoped>
.cat-header { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1.5rem; margin-bottom:2rem; }
.filter-wrap { min-width:200px; }
.filter-select { min-width:200px; }
.loading-wrap { display:flex; flex-direction:column; align-items:center; gap:1rem; padding:4rem 0; }
.spinner { width:36px; height:36px; border:3px solid var(--border); border-top-color:var(--gold); border-radius:50%; animation:spin .8s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }
.empty-state { text-align:center; padding:5rem 1rem; }
.empty-icon { font-size:3.5rem; margin-bottom:.8rem; }
.empty-msg { font-family:'Cormorant Garamond',serif; font-size:1.5rem; margin-bottom:.4rem; }
.books-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.6rem; }
.book-card { background:#fffdf6; border:1px solid var(--border); border-radius:var(--radius); box-shadow:0 2px 16px rgba(13,10,0,.1); overflow:hidden; display:flex; flex-direction:column; transition:transform .25s,box-shadow .25s; }
.book-card:hover { transform:translateY(-4px); box-shadow:0 8px 32px rgba(13,10,0,.18); }
.book-cover { position:relative; height:220px; background:var(--cream); overflow:hidden; }
.cover-img { width:100%; height:100%; object-fit:cover; transition:transform .4s; }
.book-card:hover .cover-img { transform:scale(1.04); }
.cover-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:4rem; background:linear-gradient(135deg,#e8dfc8 0%,#d4c8a8 100%); }
.cover-badge { position:absolute; top:.6rem; right:.6rem; background:var(--gold); color:var(--ink); font-size:.65rem; font-weight:500; letter-spacing:.06em; padding:.18rem .5rem; border-radius:2px; }
.book-info { padding:1.1rem 1.2rem; flex:1; display:flex; flex-direction:column; gap:.5rem; }
.book-title { font-family:'Cormorant Garamond',serif; font-size:1.25rem; font-weight:700; line-height:1.3; color:var(--ink); }
.book-autor { color:var(--muted); font-size:.8rem; }
.book-meta { list-style:none; display:flex; flex-direction:column; gap:.3rem; margin:.3rem 0; }
.book-meta li { display:flex; justify-content:space-between; align-items:center; gap:.5rem; }
.meta-label { font-size:.7rem; text-transform:uppercase; letter-spacing:.08em; color:var(--muted); white-space:nowrap; }
.cat-desc { font-size:.75rem; color:var(--muted); border-left:2px solid var(--gold); padding-left:.6rem; margin-top:.2rem; font-style:italic; }
.book-actions { margin-top:auto; padding-top:.8rem; }
.btn-sm { font-size:.72rem; padding:.45rem 1rem; }
</style>
