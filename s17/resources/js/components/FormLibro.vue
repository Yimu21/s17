<template>
  <section>
    <h2 class="section-title">Registrar Libro</h2>
    <hr class="divider" />
    <p class="section-sub">Completa el formulario para agregar un nuevo título al inventario.</p>

    <div v-if="categorias.length === 0" class="alert-warn">
      ⚠ No hay categorías registradas. Ve a la pestaña <strong>Categorías</strong> y crea al menos una antes de registrar libros.
    </div>

    <div class="form-card card">
      <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Nombre del libro *</label>
            <input v-model="form.nombre" type="text" class="form-input" placeholder="Ej: Cien años de soledad" required />
          </div>
          <div class="form-group">
            <label class="form-label">Autor *</label>
            <input v-model="form.autor" type="text" class="form-input" placeholder="Ej: Gabriel García Márquez" required />
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Editorial *</label>
            <input v-model="form.editorial" type="text" class="form-input" placeholder="Ej: Sudamericana" required />
          </div>
          <div class="form-group">
            <label class="form-label">Edición *</label>
            <input v-model="form.edicion" type="text" class="form-input" placeholder="Ej: 1ª edición" required />
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Fecha de lanzamiento *</label>
            <input v-model="form.fecha_lanzamiento" type="date" class="form-input" required />
          </div>
          <div class="form-group">
            <label class="form-label">Categoría *</label>
            <select v-model="form.categoria_id" class="form-select" required>
              <option value="">— Seleccionar —</option>
              <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
            </select>
          </div>
        </div>

        <!-- Imagen portada -->
        <div class="form-group">
          <label class="form-label">Imagen de portada</label>
          <div class="upload-zone" @click="$refs.fileInput.click()" @dragover.prevent @drop.prevent="onDrop">
            <div v-if="previewUrl" class="preview-wrap">
              <img :src="previewUrl" alt="Preview" class="img-preview" />
              <button type="button" class="btn btn-ghost btn-sm remove-img" @click.stop="removeImage">✕ Quitar</button>
            </div>
            <div v-else class="upload-hint">
              <span class="upload-icon">🖼</span>
              <p>Arrastra una imagen o <span class="link-text">haz clic para seleccionar</span></p>
              <p class="text-muted mt-1">JPG, PNG, WEBP · max 2 MB</p>
            </div>
          </div>
          <input ref="fileInput" type="file" accept="image/*" class="hidden-file" @change="onFileChange" />
        </div>

        <!-- Errors -->
        <div v-if="errors.length" class="errors-box">
          <p v-for="(e, i) in errors" :key="i" class="error-item">{{ e }}</p>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary" :disabled="submitting || categorias.length === 0">
            <span v-if="submitting" class="spinner-sm"></span>
            <span v-else>✦</span>
            {{ submitting ? 'Guardando…' : 'Registrar libro' }}
          </button>
          <button type="button" class="btn btn-ghost" @click="resetForm">Limpiar</button>
        </div>
      </form>
    </div>
  </section>
</template>

<script>
export default {
  name: 'FormLibro',
  emits: ['guardado'],
  props: {
    categorias: { type: Array, default: () => [] },
  },
  data() {
    return {
      form: { nombre: '', autor: '', editorial: '', edicion: '', fecha_lanzamiento: '', categoria_id: '', imagen_portada: null },
      previewUrl: null,
      submitting: false,
      errors: [],
    };
  },
  methods: {
    onFileChange(e) {
      const file = e.target.files[0];
      if (file) { this.form.imagen_portada = file; this.previewUrl = URL.createObjectURL(file); }
    },
    onDrop(e) {
      const file = e.dataTransfer.files[0];
      if (file && file.type.startsWith('image/')) {
        this.form.imagen_portada = file;
        this.previewUrl = URL.createObjectURL(file);
      }
    },
    removeImage() {
      this.form.imagen_portada = null;
      this.previewUrl = null;
      this.$refs.fileInput.value = '';
    },
    resetForm() {
      this.form = { nombre: '', autor: '', editorial: '', edicion: '', fecha_lanzamiento: '', categoria_id: '', imagen_portada: null };
      this.previewUrl = null;
      this.errors = [];
      this.$refs.fileInput.value = '';
    },
    async handleSubmit() {
      this.errors = [];
      this.submitting = true;
      try {
        const fd = new FormData();
        Object.entries(this.form).forEach(([k, v]) => { if (v !== null && v !== '') fd.append(k, v); });

        const res = await fetch('/api/libros', { method: 'POST', body: fd });
        const data = await res.json();

        if (!res.ok) {
          if (data.errors) {
            this.errors = Object.values(data.errors).flat();
          } else {
            this.errors = [data.message || 'Error al guardar.'];
          }
          return;
        }

        // Build the libro object with full info
        const libro = {
          ...data.libro,
          fecha_lanzamiento: new Date(data.libro.fecha_lanzamiento).toLocaleDateString('es-SV'),
          imagen_portada: data.libro.imagen_portada ? '/storage/' + data.libro.imagen_portada : null,
          categoria: this.categorias.find(c => c.id == data.libro.categoria_id) || null,
        };

        this.$emit('guardado', libro);
        this.resetForm();
      } catch {
        this.errors = ['Error de conexión. Intenta de nuevo.'];
      } finally {
        this.submitting = false;
      }
    },
  },
};
</script>

<style scoped>
.form-card { padding: 2rem; }
.alert-warn {
  background: #fff3cd; border: 1px solid #ffc107; border-radius: var(--radius);
  padding: .9rem 1.2rem; margin-bottom: 1.5rem; font-size: .82rem; color: #664d03;
}
.upload-zone {
  border: 2px dashed var(--border); border-radius: var(--radius);
  padding: 1.5rem; text-align: center; cursor: pointer;
  background: var(--cream); transition: border-color .2s;
  min-height: 120px; display: flex; align-items: center; justify-content: center;
}
.upload-zone:hover { border-color: var(--gold); }
.upload-hint { display: flex; flex-direction: column; align-items: center; gap: .4rem; }
.upload-icon { font-size: 2rem; }
.link-text { color: var(--gold); text-decoration: underline; }
.hidden-file { display: none; }
.preview-wrap { display: flex; flex-direction: column; align-items: center; gap: .8rem; }
.img-preview { max-height: 160px; max-width: 100%; border-radius: var(--radius); box-shadow: var(--shadow); }
.remove-img { font-size: .72rem; }
.errors-box {
  background: #fdf2f2; border: 1px solid #f5c6c6; border-radius: var(--radius);
  padding: .8rem 1.1rem; margin-bottom: 1rem;
}
.error-item { color: #c0392b; font-size: .8rem; }
.form-actions { display: flex; gap: .8rem; flex-wrap: wrap; margin-top: 1.5rem; }
.spinner-sm { width: 14px; height: 14px; border: 2px solid rgba(0,0,0,.2); border-top-color: var(--ink); border-radius: 50%; animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>
