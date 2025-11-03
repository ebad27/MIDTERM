/**
 * FITNESS THEME - UI Enhancements & Custom Dialogs
 * 
 * This script provides:
 * 1. Custom alert/confirm/prompt replacements
 * 2. UI animations and enhancements
 * 3. Form UI improvements (password toggles, etc.)
 * 4. Accessibility features
 */

(function() {
  'use strict';

  // ============================================
  // CUSTOM MODAL SYSTEM
  // ============================================
  let modalOverlay = null;
  let activeModal = null;

  /**
   * Create modal overlay if it doesn't exist
   */
  function ensureModalOverlay() {
    if (!modalOverlay) {
      modalOverlay = document.createElement('div');
      modalOverlay.className = 'ft-modal-overlay';
      modalOverlay.setAttribute('role', 'dialog');
      modalOverlay.setAttribute('aria-modal', 'true');
      modalOverlay.setAttribute('aria-labelledby', 'ft-modal-title');
      document.body.appendChild(modalOverlay);

      // Close on overlay click (but not on modal click)
      modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
          closeModal();
        }
      });

      // Close on ESC key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && activeModal) {
          closeModal();
        }
      });
    }
    return modalOverlay;
  }

  /**
   * Create modal content
   */
  function createModal(title, message, type = 'alert') {
    const modal = document.createElement('div');
    modal.className = 'ft-modal';
    
    const titleEl = document.createElement('h3');
    titleEl.id = 'ft-modal-title';
    titleEl.textContent = title || (type === 'confirm' ? 'Confirm' : 'Alert');
    
    const messageEl = document.createElement('p');
    messageEl.textContent = message || '';
    
    modal.appendChild(titleEl);
    modal.appendChild(messageEl);
    
    return modal;
  }

  /**
   * Close modal
   */
  function closeModal() {
    if (modalOverlay && activeModal) {
      modalOverlay.removeChild(activeModal);
      document.body.removeChild(modalOverlay);
      activeModal = null;
      modalOverlay = null;
      
      // Remove focus trap
      document.body.style.overflow = '';
    }
  }

  /**
   * Focus trap - keep focus within modal
   */
  function trapFocus(modal) {
    const focusableElements = modal.querySelectorAll(
      'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    if (firstElement) {
      firstElement.focus();
    }

    modal.addEventListener('keydown', function(e) {
      if (e.key === 'Tab') {
        if (e.shiftKey) {
          if (document.activeElement === firstElement) {
            e.preventDefault();
            lastElement.focus();
          }
        } else {
          if (document.activeElement === lastElement) {
            e.preventDefault();
            firstElement.focus();
          }
        }
      }
    });
  }

  /**
   * Show modal (promise-based)
   */
  function showModal(title, message, type = 'alert', options = {}) {
    return new Promise((resolve) => {
      ensureModalOverlay();
      const modal = createModal(title, message, type);
      
      // Add input for prompt
      let inputEl = null;
      if (type === 'prompt') {
        inputEl = document.createElement('input');
        inputEl.type = 'text';
        inputEl.className = 'ft-modal-input';
        inputEl.value = options.defaultValue || '';
        inputEl.setAttribute('aria-label', 'Input value');
        modal.appendChild(inputEl);
      }
      
      // Add action buttons
      const actions = document.createElement('div');
      actions.className = 'ft-modal-actions';
      
      if (type === 'confirm' || type === 'prompt') {
        const cancelBtn = document.createElement('button');
        cancelBtn.className = 'ft-btn ft-btn-outline';
        cancelBtn.textContent = 'Cancel';
        cancelBtn.onclick = () => {
          closeModal();
          resolve(type === 'prompt' ? null : false);
        };
        actions.appendChild(cancelBtn);
      }
      
      const confirmBtn = document.createElement('button');
      confirmBtn.className = type === 'alert' ? 'ft-btn ft-btn-primary' : 'ft-btn ft-btn-secondary';
      confirmBtn.textContent = type === 'prompt' ? 'OK' : (type === 'confirm' ? 'OK' : 'OK');
      confirmBtn.onclick = () => {
        closeModal();
        if (type === 'prompt') {
          resolve(inputEl ? inputEl.value : null);
        } else if (type === 'confirm') {
          resolve(true);
        } else {
          resolve();
        }
      };
      actions.appendChild(confirmBtn);
      
      modal.appendChild(actions);
      modalOverlay.appendChild(modal);
      activeModal = modal;
      
      // Focus trap
      trapFocus(modal);
      
      // Focus input if prompt
      if (inputEl) {
        setTimeout(() => inputEl.focus(), 100);
      }
      
      // Prevent body scroll
      document.body.style.overflow = 'hidden';
    });
  }

  // ============================================
  // OVERRIDE NATIVE DIALOGS
  // ============================================
  
  // Store original functions
  const originalAlert = window.alert;
  const originalConfirm = window.confirm;
  const originalPrompt = window.prompt;
  
  /**
   * Custom alert replacement
   */
  window.alert = function(message) {
    return showModal('Alert', message, 'alert');
  };
  
  /**
   * Custom confirm replacement
   */
  window.confirm = function(message) {
    return showModal('Confirm', message, 'confirm');
  };
  
  /**
   * Custom prompt replacement
   */
  window.prompt = function(message, defaultValue) {
    return showModal('Prompt', message, 'prompt', { defaultValue: defaultValue || '' });
  };

  // ============================================
  // FORM UI ENHANCEMENTS
  // ============================================
  
  /**
   * Add password visibility toggle
   */
  function attachPasswordToggle() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
      // Skip if already has toggle
      if (input.parentElement.querySelector('.ft-password-toggle')) {
        return;
      }
      
      const wrapper = document.createElement('div');
      wrapper.style.position = 'relative';
      wrapper.style.width = '100%';
      
      // Wrap input
      input.parentElement.insertBefore(wrapper, input);
      wrapper.appendChild(input);
      
      // Create toggle button
      const toggle = document.createElement('button');
      toggle.type = 'button';
      toggle.className = 'ft-password-toggle';
      toggle.setAttribute('aria-label', 'Toggle password visibility');
      toggle.innerHTML = '👁️';
      toggle.style.cssText = `
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.6);
        cursor: pointer;
        padding: 4px 8px;
        font-size: 1.2rem;
        transition: all 0.2s ease;
      `;
      
      toggle.addEventListener('click', function() {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        toggle.innerHTML = type === 'password' ? '👁️' : '👁️‍🗨️';
        toggle.style.color = type === 'password' 
          ? 'rgba(255, 255, 255, 0.6)' 
          : 'rgba(6, 182, 212, 0.8)';
      });
      
      wrapper.appendChild(toggle);
    });
  }

  /**
   * Add form validation styling
   */
  function enhanceFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
      const inputs = form.querySelectorAll('input, textarea, select');
      
      inputs.forEach(input => {
        // Add validation styling on blur
        input.addEventListener('blur', function() {
          if (input.hasAttribute('required') && !input.value.trim()) {
            input.style.borderColor = 'rgba(255, 77, 109, 0.6)';
            input.style.boxShadow = '0 0 12px rgba(255, 77, 109, 0.3)';
          } else {
            input.style.borderColor = '';
            input.style.boxShadow = '';
          }
        });
        
        // Remove error styling on input
        input.addEventListener('input', function() {
          if (input.value.trim()) {
            input.style.borderColor = '';
            input.style.boxShadow = '';
          }
        });
      });
    });
  }

  // ============================================
  // ENTRANCE ANIMATIONS
  // ============================================
  
  /**
   * Add entrance animations to elements
   */
  function initEntranceAnimations() {
    // Use Intersection Observer for scroll-triggered animations
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      });
      
      // Observe cards and sections
      const animatedElements = document.querySelectorAll(
        '.dashboard-card, .ft-auth-panel, .ft-glass-card, .data-table'
      );
      
      animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
      });
    }
  }

  /**
   * Add hover ripple effect to buttons
   */
  function addButtonRipple() {
    const buttons = document.querySelectorAll('.btn, .ft-btn, button');
    
    buttons.forEach(button => {
      if (button.type === 'submit' || button.onclick || button.href) {
        button.addEventListener('click', function(e) {
          const ripple = document.createElement('span');
          const rect = button.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;
          
          ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
          `;
          
          // Ensure button has relative positioning
          const position = window.getComputedStyle(button).position;
          if (position === 'static') {
            button.style.position = 'relative';
          }
          button.style.overflow = 'hidden';
          
          button.appendChild(ripple);
          
          setTimeout(() => ripple.remove(), 600);
        });
      }
    });
    
    // Add ripple animation CSS
    if (!document.getElementById('ft-ripple-style')) {
      const style = document.createElement('style');
      style.id = 'ft-ripple-style';
      style.textContent = `
        @keyframes ripple {
          to {
            transform: scale(4);
            opacity: 0;
          }
        }
      `;
      document.head.appendChild(style);
    }
  }

  // ============================================
  // ACCESSIBILITY ENHANCEMENTS
  // ============================================
  
  /**
   * Improve keyboard navigation
   */
  function enhanceAccessibility() {
    // Add skip-to-content link
    const skipLink = document.createElement('a');
    skipLink.href = '#main-content';
    skipLink.className = 'ft-skip-link';
    skipLink.textContent = 'Skip to main content';
    skipLink.style.cssText = `
      position: absolute;
      top: -40px;
      left: 0;
      background: var(--accent-blue-1);
      color: white;
      padding: 8px 16px;
      text-decoration: none;
      z-index: 10001;
      border-radius: 0 0 8px 0;
    `;
    skipLink.addEventListener('focus', function() {
      this.style.top = '0';
    });
    skipLink.addEventListener('blur', function() {
      this.style.top = '-40px';
    });
    
    if (!document.querySelector('.ft-skip-link')) {
      document.body.insertBefore(skipLink, document.body.firstChild);
    }
    
    // Add main content landmark if missing
    if (!document.getElementById('main-content')) {
      const main = document.querySelector('main, section, .dashboard, .content-section');
      if (main) {
        main.id = 'main-content';
        main.setAttribute('role', 'main');
      }
    }
  }

  // ============================================
  // INITIALIZATION
  // ============================================
  
  /**
   * Initialize all enhancements when DOM is ready
   */
  function init() {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', init);
      return;
    }
    
    // Run all enhancements
    attachPasswordToggle();
    enhanceFormValidation();
    initEntranceAnimations();
    addButtonRipple();
    enhanceAccessibility();
    
    // Re-run password toggle after dynamic content loads
    setTimeout(attachPasswordToggle, 500);
  }

  // Start initialization
  init();
  
  // Export for potential external use (optional)
  window.FitnessTheme = {
    alert: window.alert,
    confirm: window.confirm,
    prompt: window.prompt,
    showModal: showModal,
    closeModal: closeModal
  };

})();

