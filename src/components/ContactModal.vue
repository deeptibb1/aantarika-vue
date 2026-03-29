<template>
  <div id="newModal" class="newModal" :style="{ display: isVisible ? 'flex' : 'none' }">
    <div class="modal-content">
      <div class="close-btn-container">
        <span @click="closeModal" class="close-btn">✖</span>
      </div>

      <h2 class="form-title">Get your free quote and consultation</h2>

      <form @submit.prevent="submitForm">
        <div class="field">
          <input type="text" v-model="form.name" name="name" placeholder="Name" required>
        </div>
        <div class="field">
          <input type="hidden" name="leadType" value="normalLead">
        </div>
        <div class="field">
          <input type="tel" v-model="form.phone" name="phone" placeholder="Phone No." required>
        </div>
        <div class="field">
          <select v-model="form.budget" name="budget" required>
            <option value="" disabled selected>Approximate Budget</option>
            <option value="20-30 lakhs">20-30 lakhs</option>
            <option value="30-50 lakhs">30-50 lakhs</option>
            <option value="50-70 lakh">50-70 lakh</option>
            <option value="70 lakh and above">70 lakh and above</option>
          </select>
        </div>
        <div class="field">
          <select v-model="form.projectType" name="projectType" required>
            <option value="" disabled selected>Scope of Project</option>
            <option value="Home">Home Interior Design</option>
            <option value="Commercial">Commercial Interior Design</option>
            <option value="Construction">Architectural Construction</option>
          </select>
        </div>
        <div class="field">
          <input type="text" v-model="form.address" name="address" placeholder="Location" required>
        </div>
        <button type="submit" class="submit-btn" :disabled="loading">
          {{ loading ? 'SENDING...' : 'GET YOUR QUOTE' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ContactModal',
  data() {
    return {
      isVisible: false,
      loading: false,
      autoOpenTimer: null,
      form: {
        name: '',
        phone: '',
        budget: '',
        projectType: '',
        address: ''
      }
    };
  },
  mounted() {
    window.openModal = this.openModal;
    window.closeNewModal = this.closeModal;
    window.addEventListener('trigger-home-loading', this.startAutoOpenTimer);
    
    this.startAutoOpenTimer();
  },
  beforeUnmount() {
      delete window.openModal;
      delete window.closeNewModal;
      window.removeEventListener('trigger-home-loading', this.startAutoOpenTimer);
      if (this.autoOpenTimer) clearTimeout(this.autoOpenTimer);
  },
  methods: {
    startAutoOpenTimer() {
      if (this.autoOpenTimer) clearTimeout(this.autoOpenTimer);
      
      this.autoOpenTimer = setTimeout(() => {
          if (this.$route.path === '/') {
              this.openModal(); 
          }
      }, 4000);
    },
    openModal() {
      this.isVisible = true;
    },
    closeModal() {
      this.isVisible = false;
    },
    submitForm() {
      this.loading = true;
      // Simulate submission
      console.log('Form submitted:', this.form);
      setTimeout(() => {
        alert('Thank you! Your quote request has been received.');
        this.loading = false;
        this.closeModal();
      }, 1000);
    }
  },
  watch: {
    '$route'(to) {
      if (to.path === '/') {
        this.startAutoOpenTimer();
      }
    }
  }
}
</script>

<style scoped>
/* Modal Styling ported from main.blade.php */
.newModal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.75);
  display: flex; align-items: center; justify-content: center;
}

.modal-content {
  background: #fff;
  padding: 30px 25px;
  width: 90%; max-width: 400px;
  border-radius: 6px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  position: relative;
}

.close-btn-container {
  position: absolute;
  top: 10px; right: 15px;
}

.close-btn {
  cursor: pointer;
  font-size: 18px;
  color: #555;
}

.form-title {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #000;
}

.field {
  margin-bottom: 20px;
}

.field input,
.field select {
  width: 100%;
  border: none;
  border-bottom: 1px solid #ccc;
  padding: 8px 2px;
  font-size: 15px;
  outline: none;
  background: transparent;
  color: #333;
}

.field input::placeholder {
  color: #888;
}

.submit-btn {
  width: 100%;
  background: #b8904d; /* golden */
  color: white;
  font-weight: bold;
  padding: 12px 20px;
  border: none;
  border-radius: 0;
  cursor: pointer;
  text-transform: uppercase;
}

.submit-btn:hover {
  background: #a67c33;
}
</style>
