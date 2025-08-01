<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import SignupPopup from '@/components/signup-popup.vue';
import Footer from '@/components/Footer.vue';
import { useCms } from '@/composables/useCms';

const showSignupPopup = ref(false);

// CMS Integration
const { 
  currentPage, 
  settings, 
  styling, 
  loading, 
  error, 
  fetchPage, 
  fetchSettings, 
  getSetting, 
  getStyling 
} = useCms();

// Computed properties for dynamic styling
const headingColor = computed(() => getStyling('heading_color', '#1E3A8A'));
const headingFontSize = computed(() => getStyling('heading_font_size', 'text-4xl md:text-5xl'));
const textColor = computed(() => getStyling('text_color', '#1F2937'));
const textFontSize = computed(() => getStyling('text_font_size', 'text-lg'));

// Computed properties for dynamic content
const siteTitle = computed(() => getSetting('site_title', 'liveforever'));
const heroTitle = computed(() => getSetting('hero_title', 'Preserve Memories.<br/>Connect Generations.<br/><span class="italic">Live Forever.</span>'));
const heroSubtitle = computed(() => getSetting('hero_subtitle', 'Preserve stories, memories, and legacies. Live Forever helps you create a digital heirloom for your family, so your story lives on.'));
const heroButtonText = computed(() => getSetting('hero_button_text', 'CREATE YOUR MEMORIES'));
const testimonialText = computed(() => getSetting('testimonial_text', '"I finally told my story the way I always wanted to"'));
const testimonialAuthor = computed(() => getSetting('testimonial_author', '— Claire Matthews, 84 — Retired Schoolteacher'));

onMounted(async () => {
  // Fetch CMS data
  await fetchPage('home');
  await fetchSettings('general');
  await fetchSettings('styling');

  if (!localStorage.getItem('signupPopupShown')) {
    const onScroll = () => {
      showSignupPopup.value = true;
      localStorage.setItem('signupPopupShown', '1');
      window.removeEventListener('scroll', onScroll);
    };
    window.addEventListener('scroll', onScroll, { once: true });
  }
});

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
  <Head title="Welcome" />
  <div class="font-lato bg-[#F5EDE2]">
    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-[#1E3A8A]"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="flex items-center justify-center min-h-screen">
      <div class="text-center">
        <h2 class="text-2xl font-bold text-red-600 mb-4">Error Loading Content</h2>
        <p class="text-gray-600">{{ error }}</p>
      </div>
    </div>

    <!-- Main Content -->
    <div v-else>
      <!-- Top Bar -->
      <div class="flex items-center justify-center gap-8 bg-[#ffffff] text-black px-8 py-4">
          <span class="uppercase tracking-widest text-xs font-semibold hidden md:inline">Some stories deserve to be remembered forever</span>
        </div>
      <nav class="bg-[#1E3A8A] text-white px-20 py-4 flex items-center justify-between"> 
        <div class="flex items-center gap-8">
          <span class="text-2xl font-bold font-playfair tracking-tight">{{ siteTitle }}</span>
        </div>
                <div class="  hidden md:flex gap-12 text-white font-semibold">
            <Link href="/" class="hover:underline font-playfair">Home</Link>
            <Link href="/leave-a-mark" class="hover:underline font-playfair">Leave a mark</Link>
            <Link href="#" class="hover:underline font-playfair">Member</Link>
            </div>
        <div class="  hidden md:flex gap-12 text-white font-semibold">
          <Link :href="route('login')" class="ml-4 px-6 py-2 rounded-full bg-white text-[#1E3A8A] font-bold font-playfair shadow hover:bg-[#F5EDE2] transition">Sign up</Link>
        </div>
      </nav>

      <!-- Hero Section -->
      <section class="flex flex-col md:flex-row items-stretch bg-[#F5EDE2]">
        <div class="md:w-1/2 w-full flex items-center justify-center bg-[#F5EDE2] p-0 h-[600px] ">
          <video src="/landing/hero-main.mp4" autoplay loop muted playsinline class=" shadow-xl w-full h-[600px] md:h-[600px] object-cover"></video>
        </div>
        <div class="md:w-1/2 w-full flex flex-col justify-center items-end px-8 md:px-16 py-12">
          <h1 
            class="font-playfair font-bold text-right mb-6 leading-tight"
            :class="headingFontSize"
            :style="{ color: headingColor }"
            v-html="heroTitle"
          ></h1>
          <p 
            class="text-right mb-6"
            :class="textFontSize"
            :style="{ color: textColor }"
          >{{ heroSubtitle }}</p>
          <button 
            class="bg-[#1E3A8A] text-white px-8 py-3 rounded-sm font-bold font-playfair text-lg shadow hover:bg-[#283593] transition mb-4 w-max"
          >{{ heroButtonText }}</button>
          <div 
            class="italic text-right text-base mt-2"
            :style="{ color: textColor }"
          >{{ testimonialText }}<br/><span class="not-italic font-bold">{{ testimonialAuthor }}</span></div>
        </div>
      </section>

      <!-- Find Your Loved Ones -->
      <section class="bg-[#F9FAFB] py-16 px-4 md:px-24 text-center">
        <h2 class="text-3xl md:text-4xl font-playfair font-bold text-[#1E3A8A] mb-2">Find Your Loved Ones</h2>
        <p class="text-lg text-[#1F2937] mb-8">Start discovering your family story</p>
        <div class="flex flex-col md:flex-row items-center justify-center gap-12">
          <img src="/landing/find-loved-ones.jpg" alt="Find Loved Ones" class="rounded-xl shadow-lg w-full md:w-1/2 max-w-lg object-cover" />
          <div class="flex-1 flex flex-col items-center md:items-start">
            <p class="text-base text-[#1F2937] mb-4">Search billions of ancestor profiles, photographs, and historical documents.</p>
            <form class="flex flex-col md:flex-row gap-4 w-full max-w-md mx-auto md:mx-0">
              <input type="text" placeholder="Enter name" class="flex-1 px-4 py-2 rounded-md border border-[#D6D3D1] focus:ring-2 focus:ring-[#1E3A8A]" />
              <input type="text" placeholder="Enter place" class="flex-1 px-4 py-2 rounded-md border border-[#D6D3D1] focus:ring-2 focus:ring-[#1E3A8A]" />
              <button class="bg-[#1E3A8A] text-white px-6 py-2 rounded-full font-bold font-playfair shadow hover:bg-[#283593] transition">Search</button>
            </form>
          </div>
        </div>
      </section>

      <!-- Digital Legacy Platform -->
      <section class="py-12 px-4 md:px-24 text-center bg-[#F5EDE2]">
        <h3 class="text-2xl md:text-3xl font-playfair font-bold text-[#1E3A8A] mb-4">A Digital Legacy Platform To Celebrate Life, Love, and Memory</h3>
        <p class="text-base text-[#1F2937] max-w-3xl mx-auto">We all carry stories within us—of laughter, wisdom, heartache, and hope. At Live Forever, we help you preserve those cherished moments through digital profiles, photographs, written stories, and videos. Your future generations, all just a few clicks away. Like a snapshot of a soul, Live Forever brings tomorrow's history into the hands of those who cherish you most.</p>
      </section>

      <!-- CMS Content Section (if page has content) -->
      <section v-if="currentPage?.content" class="py-12 px-4 md:px-24 bg-white">
        <div class="max-w-4xl mx-auto">
          <h2 class="text-3xl font-playfair font-bold mb-6" :style="{ color: headingColor }">
            {{ currentPage.title }}
          </h2>
          <div 
            class="prose prose-lg max-w-none"
            :style="{ color: textColor }"
            v-html="currentPage.content"
          ></div>
        </div>
      </section>
    </div>

    <!-- Signup Popup -->
    <SignupPopup v-if="showSignupPopup" @close="showSignupPopup = false" />
    
    <!-- Footer -->
    <Footer />
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@700,italic&display=swap');
.font-playfair {
  font-family: 'Playfair Display', serif;
}
.font-lato {
  font-family: 'Lato', sans-serif;
}
</style>
