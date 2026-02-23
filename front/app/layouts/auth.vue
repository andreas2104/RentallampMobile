<template>
  <div class="auth-wrapper">
    <div class="auth-container">
      <div class="auth-brand">
        <NuxtLink to="/" class="brand-link">
          <span class="brand-icon">💡</span>
          <span class="brand-name">LampRental</span>
        </NuxtLink>
      </div>
      <slot />
    </div>
  </div>
</template>

<style>
/* ───── Global Reset ───── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Inter', system-ui, sans-serif;
  background: #0f0f11;
  color: #e8e8f0;
  min-height: 100vh;
}

/* ───── Auth Layout ───── */
.auth-wrapper {
  min-height: 100vh;
  display: grid;
  place-items: center;
  background:
    radial-gradient(ellipse at 20% 50%, rgba(99, 102, 241, 0.15) 0%, transparent 60%),
    radial-gradient(ellipse at 80% 20%, rgba(168, 85, 247, 0.12) 0%, transparent 50%),
    #0f0f11;
  padding: 1.5rem;
}

.auth-container {
  width: 100%;
  max-width: 440px;
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

/* ───── Brand ───── */
.auth-brand { text-align: center; }
.brand-link {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  text-decoration: none;
  color: inherit;
}
.brand-icon { font-size: 1.75rem; }
.brand-name {
  font-size: 1.4rem;
  font-weight: 700;
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* ───── Auth Card ───── */
.auth-card {
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 1.25rem;
  padding: 2rem;
  backdrop-filter: blur(16px);
  box-shadow: 0 24px 64px rgba(0, 0, 0, 0.5);
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

/* ───── Auth Header ───── */
.auth-header { text-align: center; }
.auth-icon { font-size: 2.5rem; margin-bottom: .5rem; }
.auth-header h1 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #f1f1f8;
}
.auth-header p { color: #8b8ba7; font-size: .925rem; margin-top: .25rem; }

/* ───── Form ───── */
.auth-form { display: flex; flex-direction: column; gap: 1rem; }

.field { display: flex; flex-direction: column; gap: .4rem; }
.field label {
  font-size: .8rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .05em;
  color: #8b8ba7;
}
.field small { font-size: .7rem; color: #5f5f7a; font-weight: 400; text-transform: none; letter-spacing: 0; }
.field input {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: .6rem;
  padding: .7rem 1rem;
  color: #f1f1f8;
  font-size: .95rem;
  transition: border-color .2s, box-shadow .2s;
  outline: none;
  width: 100%;
}
.field input:focus {
  border-color: #818cf8;
  box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
}
.field input::placeholder { color: #4a4a62; }

/* ───── Fieldset groups (Customer register) ───── */
.field-group {
  border: 1px solid rgba(255,255,255,0.07);
  border-radius: .8rem;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: .85rem;
}
.field-group legend {
  font-size: .75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: #818cf8;
  padding: 0 .5rem;
}

/* ───── Button ───── */
.btn-primary {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: #fff;
  border: none;
  border-radius: .7rem;
  padding: .8rem 1rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: opacity .2s, transform .1s;
  margin-top: .25rem;
}
.btn-primary:hover { opacity: .9; }
.btn-primary:active { transform: scale(.98); }
.btn-primary:disabled { opacity: .5; cursor: not-allowed; }

/* ───── Messages ───── */
.error {
  color: #f87171;
  font-size: .875rem;
  background: rgba(248, 113, 113, 0.08);
  border: 1px solid rgba(248, 113, 113, 0.25);
  border-radius: .5rem;
  padding: .5rem .75rem;
}

.success-message {
  color: #4ade80;
  font-size: .9rem;
  background: rgba(74, 222, 128, 0.08);
  border: 1px solid rgba(74, 222, 128, 0.25);
  border-radius: .75rem;
  padding: 1rem;
  text-align: center;
}

/* ───── Footer link ───── */
.auth-link {
  text-align: center;
  font-size: .875rem;
  color: #8b8ba7;
}
.auth-link a { color: #818cf8; text-decoration: none; font-weight: 600; }
.auth-link a:hover { color: #c084fc; }
</style>
