<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CERAD | Admin Dashboard</title>
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Tailwind CSS 4.0 -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">

    <style type="text/tailwindcss">
        @theme {
            --color-glass: rgba(255, 255, 255, 0.03);
            --color-glass-border: rgba(255, 255, 255, 0.08);
            --font-outfit: 'Outfit', sans-serif;
            --font-inter: 'Inter', sans-serif;
        }

        [x-cloak] { display: none !important; }

        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .input-dark {
            @apply bg-white/5 border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all placeholder:text-white/20;
        }

        .btn-premium {
            @apply bg-white text-black hover:bg-indigo-500 hover:text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 shadow-xl flex items-center gap-2 active:scale-95;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>
</head>
<body class="bg-[#050505] text-white font-inter min-h-screen selection:bg-indigo-500/30" x-data="adminApp()" x-init="refreshIcons()">
    
    <!-- Background Decor -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-600/10 blur-[120px] rounded-full"></div>
        <div class="absolute top-[20%] -right-[5%] w-[30%] h-[30%] bg-purple-600/5 blur-[100px] rounded-full"></div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 px-8 py-6 flex justify-between items-center glass-panel border-x-0 border-t-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <i data-lucide="layout-dashboard" class="w-5 h-5 text-white"></i>
            </div>
            <div>
                <h1 class="text-xl font-outfit font-extrabold tracking-tighter uppercase">CERAD <span class="text-xs font-light text-white/40 tracking-widest pl-1">Admin</span></h1>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <a href="../index.html" target="_blank" class="text-white/40 hover:text-white transition-colors text-sm font-medium flex items-center gap-2">
                <i data-lucide="external-link" class="w-4 h-4"></i> 브로셔 보기
            </a>
            <button @click="saveAll" class="btn-premium">
                <i data-lucide="save" class="w-4 h-4"></i>
                변경사항 저장
            </button>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8 relative z-10">
        <!-- Dashboard Header -->
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-indigo-400 text-xs font-bold tracking-[0.3em] uppercase mb-2 block">Management Center</span>
                <h2 class="text-4xl font-outfit font-extrabold text-white tracking-tight">Product Catalog</h2>
            </div>
            <button @click="addProduct" class="flex items-center gap-2 bg-white/5 hover:bg-white/10 border border-white/10 px-5 py-2.5 rounded-xl text-sm font-bold transition-all active:scale-95 group">
                <i data-lucide="plus-circle" class="w-4 h-4 text-indigo-400 group-hover:scale-110 transition-transform"></i>
                상품 추가하기
            </button>
        </div>

        <!-- Product List -->
        <div class="grid grid-cols-1 gap-8">
            <template x-for="(product, index) in products" :key="product.id">
                <div class="glass-panel rounded-[2rem] overflow-hidden group transition-all duration-500 hover:border-white/20 hover:shadow-2xl hover:shadow-indigo-500/5"
                     x-init="$nextTick(() => refreshIcons())">
                    <div class="flex flex-col lg:flex-row">
                        <!-- Left: Image Preview & Upload -->
                        <div class="w-full lg:w-80 bg-white/[0.02] flex flex-col items-center justify-center p-8 border-b lg:border-b-0 lg:border-r border-white/5 relative group/img">
                            <div class="relative w-full aspect-[3/4] rounded-2xl overflow-hidden glass-panel flex items-center justify-center shadow-inner">
                                <img :src="'../' + product.image" class="w-full h-full object-contain p-4 transition-transform duration-700 group-hover/img:scale-110" x-show="product.image">
                                <div class="flex flex-col items-center gap-2 text-white/20" x-show="!product.image">
                                    <i data-lucide="image-plus" class="w-12 h-12 stroke-1"></i>
                                    <span class="text-xs font-medium">이미지 없음</span>
                                </div>
                            </div>
                            
                            <label class="mt-6 cursor-pointer bg-white text-black hover:bg-indigo-500 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-xl active:scale-95 flex items-center gap-2">
                                <i data-lucide="upload-cloud" class="w-3.5 h-3.5"></i>
                                이미지 업로드
                                <input type="file" @change="uploadImage($event, index)" class="hidden">
                            </label>
                        </div>

                        <!-- Right: Form Content -->
                        <div class="flex-1 p-8 md:p-10 space-y-10">
                            <!-- Header Row -->
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div class="w-full max-w-sm">
                                    <label class="block text-[10px] font-bold text-white/30 uppercase tracking-[0.2em] mb-2 px-1">Unique Product Code</label>
                                    <div class="relative">
                                        <i data-lucide="hash" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-white/20"></i>
                                        <input type="text" x-model="product.code" class="input-dark w-full pl-11 font-mono tracking-wider" placeholder="E.g. CERAD-001">
                                    </div>
                                </div>
                                <div class="w-full max-w-sm">
                                    <label class="block text-[10px] font-bold text-white/30 uppercase tracking-[0.2em] mb-2 px-1">Video Embed URL (YouTube/Vimeo)</label>
                                    <div class="relative">
                                        <i data-lucide="video" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-white/20"></i>
                                        <input type="text" x-model="product.videoUrl" class="input-dark w-full pl-11" placeholder="https://www.youtube.com/embed/...">
                                    </div>
                                </div>
                                <button @click="removeProduct(index)" class="w-12 h-12 rounded-2xl bg-red-500/5 border border-red-500/10 text-red-500/40 hover:text-red-500 hover:bg-red-500/20 transition-all flex items-center justify-center active:scale-90 shrink-0">
                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <!-- Translation Grids -->
                            <div class="grid grid-cols-1 gap-12">
                                <!-- KO Section -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-indigo-400 border-b border-indigo-500/20 pb-2">
                                        <i data-lucide="languages" class="w-4 h-4"></i>
                                        <span class="text-[11px] font-bold uppercase tracking-widest">KOREAN (KO)</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <input type="text" x-model="product.translations.ko.title" placeholder="상품 이름" class="input-dark">
                                        <input type="text" x-model="product.translations.ko.price" placeholder="가격 (예: ₩450,000)" class="input-dark">
                                        <textarea x-model="product.translations.ko.description" placeholder="간략한 설명..." rows="2" class="input-dark col-span-full"></textarea>
                                        <textarea x-model="product.translations.ko.specs" placeholder="상세 스펙 (한 줄에 하나씩 입력하세요)" rows="4" class="input-dark col-span-full"></textarea>
                                    </div>
                                </div>

                                <!-- EN Section -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-indigo-400 border-b border-indigo-500/20 pb-2">
                                        <i data-lucide="globe" class="w-4 h-4"></i>
                                        <span class="text-[11px] font-bold uppercase tracking-widest">ENGLISH (EN)</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <input type="text" x-model="product.translations.en.title" placeholder="Product Name" class="input-dark">
                                        <input type="text" x-model="product.translations.en.price" placeholder="Price (E.g. $380)" class="input-dark">
                                        <textarea x-model="product.translations.en.description" placeholder="Brief description..." rows="2" class="input-dark col-span-full"></textarea>
                                        <textarea x-model="product.translations.en.specs" placeholder="Detailed Specifications..." rows="4" class="input-dark col-span-full"></textarea>
                                    </div>
                                </div>

                                <!-- ZH Section -->
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-indigo-400 border-b border-indigo-500/20 pb-2">
                                        <i data-lucide="message-square" class="w-4 h-4"></i>
                                        <span class="text-[11px] font-bold uppercase tracking-widest">CHINESE (ZH)</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <input type="text" x-model="product.translations.zh.title" placeholder="产品名称" class="input-dark">
                                        <input type="text" x-model="product.translations.zh.price" placeholder="价格 (E.g. ¥2,680)" class="input-dark">
                                        <textarea x-model="product.translations.zh.description" placeholder="简短的介绍..." rows="2" class="input-dark col-span-full"></textarea>
                                        <textarea x-model="product.translations.zh.specs" placeholder="详细规格..." rows="4" class="input-dark col-span-full"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="products.length === 0" class="text-center py-32 glass-panel rounded-[3rem] border-dashed border-white/10" x-cloak>
            <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="box" class="w-10 h-10 text-white/20"></i>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">등록된 상품이 없습니다</h3>
            <p class="text-white/40 mb-8">새로운 상품을 추가하여 브로셔를 채워보세요.</p>
            <button @click="addProduct" class="btn-premium mx-auto">
                <i data-lucide="plus" class="w-4 h-4"></i> 상품 추가하기
            </button>
        </div>
    </main>

    <!-- Success Toast -->
    <div x-show="showToast" 
         x-transition:enter="transition ease-out duration-300 transform" 
         x-transition:enter-start="opacity-0 translate-y-10 scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform" 
         x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
         x-transition:leave-end="opacity-0 translate-y-10 scale-95"
         x-cloak 
         class="fixed bottom-10 right-10 bg-indigo-600 text-white px-8 py-5 rounded-2xl shadow-[0_20px_60px_-15px_rgba(79,70,229,0.5)] z-[100] flex items-center gap-4 border border-white/20">
        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
            <i data-lucide="check" class="w-5 h-5"></i>
        </div>
        <div>
            <p class="font-bold">성공적으로 저장되었습니다!</p>
            <p class="text-xs text-white/70">브로셔에 변경사항이 즉시 반영되었습니다.</p>
        </div>
    </div>

    <script>
        function adminApp() {
            return {
                products: [],
                showToast: false,

                async init() {
                    try {
                        const res = await fetch('api.php?action=get_products');
                        if (!res.ok) throw new Error('서버 응답 오류 (HTTP ' + res.status + ')');
                        const data = await res.json();
                        
                        if (data.error) throw new Error(data.error);
                        
                        this.products = data.products || [];
                        this.refreshIcons();
                        console.log('Products loaded:', this.products.length);
                    } catch (err) {
                        console.error('Initialization failed:', err);
                        alert('데이터를 불러오는데 실패했습니다: ' + err.message);
                    }
                },

                refreshIcons() {
                    setTimeout(() => {
                        if (window.lucide) {
                            window.lucide.createIcons();
                        }
                    }, 100);
                },

                addProduct() {
                    // Find the highest ID and increment
                    let maxId = 0;
                    if (this.products && Array.isArray(this.products) && this.products.length > 0) {
                        this.products.forEach(p => {
                            const idNum = parseInt(p.id);
                            if (!isNaN(idNum) && idNum > maxId) maxId = idNum;
                        });
                    }
                    const newId = maxId + 1;

                    const newProduct = {
                        id: newId,
                        code: 'PROD-' + String(newId).padStart(3, '0'),
                        image: '',
                        videoUrl: '',
                        themeColor: '#303030',
                        translations: {
                            ko: { title: '', description: '', specs: '', price: '' },
                            en: { title: '', description: '', specs: '', price: '' },
                            zh: { title: '', description: '', specs: '', price: '' }
                        }
                    };

                    this.products.unshift(newProduct);
                    
                    // Force a re-render/scan for icons
                    this.$nextTick(() => {
                        this.refreshIcons();
                        // Scroll to the top where new product is added
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                },

                removeProduct(index) {
                    if (confirm('이 상품을 영구적으로 삭제하시겠습니까?')) {
                        this.products.splice(index, 1);
                        this.$nextTick(() => this.refreshIcons());
                    }
                },

                async uploadImage(event, index) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const formData = new FormData();
                    formData.append('image', file);

                    try {
                        const res = await fetch('api.php?action=upload_image', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.products[index].image = data.url;
                        } else {
                            throw new Error(data.error || '업로드 실패');
                        }
                    } catch (err) {
                        alert('이미지 업로드 실패: ' + err.message);
                    }
                },

                async saveAll() {
                    try {
                        const res = await fetch('api.php?action=save_products', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ products: this.products })
                        });
                        const data = await res.json();
                        if (data.success) {
                            // Show standard alert as requested
                            alert('성공적으로 저장되었습니다! 브로셔에 즉시 반영됩니다.');
                            
                            // Also show the premium toast UI
                            this.showToast = true;
                            setTimeout(() => this.showToast = false, 4000);
                        } else {
                            throw new Error(data.error || '저장 중 오류 발생');
                        }
                    } catch (err) {
                        console.error('Save failed:', err);
                        alert('저장 중 오류가 발생했습니다: ' + err.message);
                    }
                }
            }
        }
    </script>
</body>
</html>
