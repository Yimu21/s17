<template>
  <div class="app-wrapper">
    <!-- ═══════════════ HEADER ═══════════════ -->
    <header class="site-header">
      <div class="header-inner">
        <div class="brand">
          <span class="brand-icon">📚</span>
          <div>
            <h1 class="brand-title">BIBLIOTHECA</h1>
            <p class="brand-sub">Sistema de Inventario de Librería</p>
          </div>
        </div>
        <nav class="main-nav">
          <button
            :class="['nav-btn', activeTab === 'catalogo' ? 'active' : '']"
            @click="activeTab = 'catalogo'"
          >
            <span class="nav-icon">🏛</span> Catálogo
          </button>
          <button
            :class="['nav-btn', activeTab === 'registrar' ? 'active' : '']"
            @click="activeTab = 'registrar'"
          >
            <span class="nav-icon">✦</span> Registrar Libro
          </button>
          <button
            :class="['nav-btn', activeTab === 'categorias' ? 'active' : '']"
            @click="activeTab = 'categorias'"
          >
            <span class="nav-icon">🗂</span> Categorías
          </button>
        </nav>
      </div>
    </header>

    <!-- ═══════════════ MAIN ═══════════════ -->
    <main class="site-main">
      <Catalogo
        v-if="activeTab === 'catalogo'"
        :libros="libros"
        :loading="loadingLibros"
        @eliminar="eliminarLibro"
      />
      <FormLibro
        v-else-if="activeTab === 'registrar'"
        :categorias="categorias"
        @guardado="onLibroGuardado"
      />
      <GestionCategorias
        v-else-if="activeTab === 'categorias'"
        :categorias="categorias"
        @actualizar="fetchCategorias"
      />
    </main>

    <!-- ═══════════════ FOOTER ═══════════════ -->
    <footer class="site-footer">
      <p>BIBLIOTHECA &copy; {{ new Date().getFullYear() }} · Programación IV</p>
    </footer>

    <!-- Toast global -->
    <transition name="toast">
      <div v-if="toast.visible" :class="['toast', toast.type]">
        {{ toast.message }}
      </div>
    </transition>
  </div>
</template>

<script>
import Catalogo          from './components/Catalogo.vue';
import FormLibro         from './components/FormLibro.vue';
import GestionCategorias from './components/GestionCategorias.vue';

export default {
  name: 'App',
  components: { Catalogo, FormLibro, GestionCategorias },

  data() {
    return {
      activeTab:    'catalogo',
      libros:       [],
      categorias:   [],
      loadingLibros: false,
      toast: { visible: false, message: '', type: 'success' },
    };
  },

  mounted() {
    this.fetchLibros();
    this.fetchCategorias();
  },

  methods: {
    async fetchLibros() {
      this.loadingLibros = true;
      try {
        const res  = await fetch('/api/libros');
        this.libros = await res.json();
      } catch {
        this.showToast('Error al cargar los libros.', 'error');
      } finally {
        this.loadingLibros = false;
      }
    },

    async fetchCategorias() {
      try {
        const res       = await fetch('/api/categorias');
        this.categorias = await res.json();
      } catch {
        this.showToast('Error al cargar las categorías.', 'error');
      }
    },

    async eliminarLibro(id) {
      if (!confirm('¿Deseas eliminar este libro del inventario?')) return;
      try {
        await fetch(`/api/libros/${id}`, { method: 'DELETE' });
        this.libros = this.libros.filter(l => l.id !== id);
        this.showToast('Libro eliminado correctamente.', 'success');
      } catch {
        this.showToast('Error al eliminar el libro.', 'error');
      }
    },

    onLibroGuardado(libro) {
      this.libros.unshift(libro);
      this.showToast('¡Libro registrado exitosamente!', 'success');
      this.activeTab = 'catalogo';
    },

    showToast(message, type = 'success') {
      this.toast = { visible: true, message, type };
      setTimeout(() => { this.toast.visible = false; }, 3500);
    },
  },
};
</script>

<style>
/* ──────────────────────────────────────────
   DESIGN SYSTEM  –  Art Deco / Editorial
   Palette: Deep Ink (#0d0d0d), Aged Parchment (#f5efe0),
            Burnished Gold (#c9973a), Wine (#7c2d35)
   Fonts: Cormorant Garamond (display) + DM Mono (body)
────────────────────────────────────────── */
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400;1,600&family=DM+Mono:wght@300;400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --ink:       #0d0d0d;
  --parchment: #f5efe0;
  --cream:     #ece5d0;
  --gold:      #c9973a;
  --gold-lt:   #e8b95a;
  --wine:      #7c2d35;
  --wine-lt:   #a34550;
  --text:      #1a1206;
  --muted:     #6b5d45;
  --border:    #c5b48a;
  --shadow:    0 4px 24px rgba(13,10,0,.18);
  --radius:    4px;
}

html { scroll-behavior: smooth; }

body {
  background: var(--parchment);
  color: var(--text);
  font-family: 'DM Mono', monospace;
  font-size: 14px;
  line-height: 1.6;
  min-height: 100vh;
}

/* ── Background noise texture ── */
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.04'/%3E%3C/svg%3E");
  pointer-events: none;
  z-index: 0;
}

.app-wrapper { position: relative; z-index: 1; min-height: 100vh; display: flex; flex-direction: column; }

/* ── Header ── */
.site-header {
  background: var(--ink);
  border-bottom: 3px solid var(--gold);
  padding: 0 2rem;
  position: sticky; top: 0; z-index: 100;
}
.header-inner {
  max-width: 1200px; margin: 0 auto;
  display: flex; align-items: center; justify-content: space-between;
  padding: 1rem 0;
  gap: 1.5rem;
  flex-wrap: wrap;
}
.brand { display: flex; align-items: center; gap: .9rem; }
.brand-icon { font-size: 2rem; }
.brand-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.9rem; font-weight: 700;
  color: var(--gold);
  letter-spacing: .18em;
}
.brand-sub { color: #a0917a; font-size: .72rem; letter-spacing: .12em; }

/* ── Nav ── */
.main-nav { display: flex; gap: .5rem; flex-wrap: wrap; }
.nav-btn {
  background: transparent;
  border: 1px solid #3a3026;
  color: #c5b48a;
  padding: .5rem 1.1rem;
  font-family: 'DM Mono', monospace;
  font-size: .78rem;
  letter-spacing: .08em;
  cursor: pointer;
  border-radius: var(--radius);
  transition: all .2s;
  display: flex; align-items: center; gap: .4rem;
}
.nav-btn:hover { border-color: var(--gold-lt); color: var(--gold-lt); }
.nav-btn.active {
  background: var(--gold);
  border-color: var(--gold);
  color: var(--ink);
  font-weight: 500;
}

/* ── Main ── */
.site-main { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 2.5rem 1.5rem; }

/* ── Footer ── */
.site-footer {
  background: var(--ink);
  border-top: 1px solid #2a2016;
  color: #5a4e3a;
  text-align: center;
  padding: .9rem;
  font-size: .72rem;
  letter-spacing: .1em;
}

/* ── Toast ── */
.toast {
  position: fixed; bottom: 1.8rem; right: 1.8rem; z-index: 9999;
  padding: .8rem 1.4rem;
  border-radius: var(--radius);
  font-size: .82rem;
  font-family: 'DM Mono', monospace;
  box-shadow: var(--shadow);
  max-width: 320px;
}
.toast.success { background: var(--gold); color: var(--ink); }
.toast.error   { background: var(--wine); color: #f5efe0; }

.toast-enter-active, .toast-leave-active { transition: all .35s; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(12px); }

/* ── Section titles ── */
.section-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 2.2rem; font-weight: 700;
  color: var(--ink);
  letter-spacing: .04em;
  margin-bottom: .3rem;
}
.section-sub {
  color: var(--muted);
  font-size: .78rem;
  letter-spacing: .08em;
  margin-bottom: 2rem;
}
.divider {
  border: none;
  border-top: 2px solid var(--gold);
  width: 4rem;
  margin: .6rem 0 2rem;
}

/* ── Card base ── */
.card {
  background: #fffdf6;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

/* ── Form elements ── */
.form-group { display: flex; flex-direction: column; gap: .4rem; margin-bottom: 1.2rem; }
.form-label { font-size: .75rem; letter-spacing: .1em; color: var(--muted); text-transform: uppercase; }
.form-input, .form-select, .form-textarea {
  background: var(--cream);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: .6rem .9rem;
  font-family: 'DM Mono', monospace;
  font-size: .82rem;
  color: var(--text);
  transition: border-color .2s, box-shadow .2s;
  width: 100%;
}
.form-input:focus, .form-select:focus, .form-textarea:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(201,151,58,.15);
}
.form-textarea { resize: vertical; min-height: 80px; }

/* ── Buttons ── */
.btn {
  font-family: 'DM Mono', monospace;
  font-size: .8rem;
  letter-spacing: .08em;
  padding: .65rem 1.4rem;
  border-radius: var(--radius);
  cursor: pointer;
  border: none;
  transition: all .2s;
  display: inline-flex; align-items: center; gap: .5rem;
}
.btn-primary {
  background: var(--gold);
  color: var(--ink);
  font-weight: 500;
}
.btn-primary:hover { background: var(--gold-lt); transform: translateY(-1px); box-shadow: 0 4px 14px rgba(201,151,58,.35); }
.btn-danger { background: var(--wine); color: #f5efe0; }
.btn-danger:hover { background: var(--wine-lt); }
.btn-ghost {
  background: transparent;
  border: 1px solid var(--border);
  color: var(--muted);
}
.btn-ghost:hover { border-color: var(--gold); color: var(--gold); }
.btn:disabled { opacity: .5; cursor: not-allowed; transform: none !important; }

/* ── Badge ── */
.badge {
  display: inline-block;
  background: var(--gold);
  color: var(--ink);
  font-size: .68rem;
  font-weight: 500;
  letter-spacing: .08em;
  padding: .2rem .55rem;
  border-radius: 2px;
}

/* ── Utility ── */
.text-muted { color: var(--muted); }
.mt-1 { margin-top: .5rem; }
.mt-2 { margin-top: 1rem; }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
@media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
