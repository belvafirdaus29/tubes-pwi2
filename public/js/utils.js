/* ========================================
   FaceAttend - Utility Functions
   ======================================== */

// Validation Utilities
const Validator = {
    // Email validation
    isEmail: (email) => {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },
    
    // Phone number validation (Indonesian format)
    isPhone: (phone) => {
        const re = /^(\+62|62|0)8[1-9][0-9]{6,9}$/;
        return re.test(phone.replace(/[\s-]/g, ''));
    },
    
    // NIP validation (Indonesian employee ID format)
    isNIP: (nip) => {
        const re = /^[0-9]{10,20}$/;
        return re.test(nip);
    },
    
    // Required field validation
    required: (value) => {
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    
    // Min length validation
    minLength: (value, min) => {
        return value && value.length >= min;
    },
    
    // Max length validation
    maxLength: (value, max) => {
        return !value || value.length <= max;
    },
    
    // Numeric validation
    isNumeric: (value) => {
        return !isNaN(value) && !isNaN(parseFloat(value));
    },
    
    // Date validation
    isDate: (dateString) => {
        const date = new Date(dateString);
        return date instanceof Date && !isNaN(date);
    },
    
    // Future date validation
    isFutureDate: (dateString) => {
        const date = new Date(dateString);
        const now = new Date();
        return date > now;
    },
    
    // Past date validation
    isPastDate: (dateString) => {
        const date = new Date(dateString);
        const now = new Date();
        return date < now;
    }
};

// Form Utilities
const FormHelper = {
    // Serialize form to object
    serialize: (form) => {
        const formData = new FormData(form);
        const object = {};
        formData.forEach((value, key) => {
            if (object[key]) {
                if (!Array.isArray(object[key])) {
                    object[key] = [object[key]];
                }
                object[key].push(value);
            } else {
                object[key] = value;
            }
        });
        return object;
    },
    
    // Populate form with data
    populate: (form, data) => {
        Object.keys(data).forEach(key => {
            const input = form.querySelector(`[name="${key}"], [id="${key}"]`);
            if (input) {
                if (input.type === 'checkbox') {
                    input.checked = data[key];
                } else if (input.type === 'radio') {
                    const radio = form.querySelector(`[name="${key}"][value="${data[key]}"]`);
                    if (radio) radio.checked = true;
                } else {
                    input.value = data[key];
                }
            }
        });
    },
    
    // Clear form
    clear: (form) => {
        form.reset();
        const validationElements = form.querySelectorAll('.is-invalid, .is-valid');
        validationElements.forEach(element => {
            element.classList.remove('is-invalid', 'is-valid');
        });
    },
    
    // Validate form
    validate: (form, rules) => {
        let isValid = true;
        const formData = FormHelper.serialize(form);
        
        Object.keys(rules).forEach(field => {
            const input = form.querySelector(`[name="${field}"], [id="${field}"]`);
            const value = formData[field];
            const fieldRules = rules[field];
            
            let fieldValid = true;
            
            fieldRules.forEach(rule => {
                if (typeof rule === 'string') {
                    // Built-in validation rules
                    switch(rule) {
                        case 'required':
                            if (!Validator.required(value)) {
                                fieldValid = false;
                                FormHelper.showError(input, 'Field ini wajib diisi');
                            }
                            break;
                        case 'email':
                            if (value && !Validator.isEmail(value)) {
                                fieldValid = false;
                                FormHelper.showError(input, 'Format email tidak valid');
                            }
                            break;
                        case 'phone':
                            if (value && !Validator.isPhone(value)) {
                                fieldValid = false;
                                FormHelper.showError(input, 'Format nomor telepon tidak valid');
                            }
                            break;
                        case 'numeric':
                            if (value && !Validator.isNumeric(value)) {
                                fieldValid = false;
                                FormHelper.showError(input, 'Field ini harus berupa angka');
                            }
                            break;
                    }
                } else if (typeof rule === 'object') {
                    // Custom validation rules
                    if (rule.min && !Validator.minLength(value, rule.min)) {
                        fieldValid = false;
                        FormHelper.showError(input, `Minimal ${rule.min} karakter`);
                    } else if (rule.max && !Validator.maxLength(value, rule.max)) {
                        fieldValid = false;
                        FormHelper.showError(input, `Maksimal ${rule.max} karakter`);
                    } else if (rule.pattern && !rule.pattern.test(value)) {
                        fieldValid = false;
                        FormHelper.showError(input, rule.message || 'Format tidak valid');
                    } else if (rule.custom && !rule.custom(value)) {
                        fieldValid = false;
                        FormHelper.showError(input, rule.message || 'Validasi gagal');
                    }
                } else if (typeof rule === 'function') {
                    // Function validation
                    const result = rule(value);
                    if (result !== true) {
                        fieldValid = false;
                        FormHelper.showError(input, result || 'Validasi gagal');
                    }
                }
            });
            
            if (fieldValid) {
                FormHelper.clearError(input);
            } else {
                isValid = false;
            }
        });
        
        return isValid;
    },
    
    // Show error message
    showError: (input, message) => {
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        
        let feedback = input.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            input.parentNode.appendChild(feedback);
        }
        feedback.textContent = message;
    },
    
    // Clear error message
    clearError: (input) => {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        
        const feedback = input.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    }
};

// Date Utilities
const DateHelper = {
    // Format date to Indonesian format
    format: (date, format = 'long') => {
        const d = new Date(date);
        const options = {
            long: { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' },
            medium: { year: 'numeric', month: 'long', day: 'numeric' },
            short: { day: 'numeric', month: 'short', year: 'numeric' },
            time: { hour: '2-digit', minute: '2-digit' },
            datetime: { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit', 
                minute: '2-digit'
            }
        };
        
        return d.toLocaleDateString('id-ID', options[format] || options.long);
    },
    
    // Get start of week
    startOfWeek: (date) => {
        const d = new Date(date);
        const day = d.getDay();
        const diff = d.getDate() - day + (day === 0 ? -6 : 1);
        return new Date(d.setDate(diff));
    },
    
    // Get end of week
    endOfWeek: (date) => {
        const d = new Date(date);
        const day = d.getDay();
        const diff = d.getDate() - day + (day === 0 ? 0 : 7);
        return new Date(d.setDate(diff));
    },
    
    // Get start of month
    startOfMonth: (date) => {
        return new Date(date.getFullYear(), date.getMonth(), 1);
    },
    
    // Get end of month
    endOfMonth: (date) => {
        return new Date(date.getFullYear(), date.getMonth() + 1, 0);
    },
    
    // Add days to date
    addDays: (date, days) => {
        const result = new Date(date);
        result.setDate(result.getDate() + days);
        return result;
    },
    
    // Subtract days from date
    subtractDays: (date, days) => {
        return DateHelper.addDays(date, -days);
    },
    
    // Get difference in days
    daysDiff: (date1, date2) => {
        const oneDay = 24 * 60 * 60 * 1000;
        return Math.round(Math.abs((new Date(date1) - new Date(date2)) / oneDay));
    },
    
    // Check if date is today
    isToday: (date) => {
        const today = new Date();
        const checkDate = new Date(date);
        return checkDate.toDateString() === today.toDateString();
    },
    
    // Check if date is in current week
    isCurrentWeek: (date) => {
        const today = new Date();
        const startOfWeek = DateHelper.startOfWeek(today);
        const endOfWeek = DateHelper.endOfWeek(today);
        const checkDate = new Date(date);
        return checkDate >= startOfWeek && checkDate <= endOfWeek;
    },
    
    // Check if date is in current month
    isCurrentMonth: (date) => {
        const today = new Date();
        const checkDate = new Date(date);
        return checkDate.getMonth() === today.getMonth() && 
               checkDate.getFullYear() === today.getFullYear();
    }
};

// File Utilities
const FileHelper = {
    // Format file size
    formatSize: (bytes) => {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    },
    
    // Get file extension
    getExtension: (filename) => {
        return filename.slice((filename.lastIndexOf(".") - 1 >>> 0) + 2);
    },
    
    // Check if file is image
    isImage: (file) => {
        const imageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        return imageTypes.includes(file.type);
    },
    
    // Check if file size is within limit
    isSizeValid: (file, maxSizeMB = 5) => {
        const maxSizeBytes = maxSizeMB * 1024 * 1024;
        return file.size <= maxSizeBytes;
    },
    
    // Read file as base64
    readAsBase64: (file) => {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    },
    
    // Download file
    download: (data, filename, type = 'application/octet-stream') => {
        const blob = new Blob([data], { type });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    }
};

// String Utilities
const StringHelper = {
    // Capitalize first letter
    capitalize: (str) => {
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    },
    
    // Convert to title case
    titleCase: (str) => {
        return str.replace(/\w\S*/g, (txt) => 
            txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase()
        );
    },
    
    // Slugify string
    slugify: (str) => {
        return str.toString().toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    },
    
    // Truncate string
    truncate: (str, length, ending = '...') => {
        if (str.length > length) {
            return str.substring(0, length - ending.length) + ending;
        }
        return str;
    },
    
    // Remove HTML tags
    stripHtml: (html) => {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    },
    
    // Escape HTML
    escapeHtml: (text) => {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
};

// Array Utilities
const ArrayHelper = {
    // Remove duplicates
    unique: (arr) => {
        return [...new Set(arr)];
    },
    
    // Group array by key
    groupBy: (arr, key) => {
        return arr.reduce((groups, item) => {
            const group = item[key];
            groups[group] = groups[group] || [];
            groups[group].push(item);
            return groups;
        }, {});
    },
    
    // Sort array by key
    sortBy: (arr, key, order = 'asc') => {
        return arr.sort((a, b) => {
            if (order === 'desc') {
                return b[key] > a[key] ? 1 : -1;
            }
            return a[key] > b[key] ? 1 : -1;
        });
    },
    
    // Filter array by key
    filterBy: (arr, key, value) => {
        return arr.filter(item => item[key] === value);
    },
    
    // Find item in array
    findBy: (arr, key, value) => {
        return arr.find(item => item[key] === value);
    },
    
    // Paginate array
    paginate: (arr, page, pageSize) => {
        const start = (page - 1) * pageSize;
        const end = start + pageSize;
        return arr.slice(start, end);
    },
    
    // Shuffle array
    shuffle: (arr) => {
        const shuffled = [...arr];
        for (let i = shuffled.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
        }
        return shuffled;
    }
};

// Export all utilities
window.Utils = {
    Validator,
    FormHelper,
    DateHelper,
    FileHelper,
    StringHelper,
    ArrayHelper
};