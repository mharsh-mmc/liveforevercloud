import { ref, reactive } from 'vue'
import axios from 'axios'

interface Page {
  id: number
  title: string
  slug: string
  content?: string
  meta_title?: string
  meta_description?: string
  featured_image?: string
  is_published: boolean
  sort_order: number
  styling?: any
  created_at: string
  updated_at: string
}

interface Setting {
  [key: string]: any
}

interface Styling {
  heading_color?: string
  heading_font_size?: string
  text_color?: string
  text_font_size?: string
  [key: string]: any
}

export function useCms() {
  const pages = ref<Page[]>([])
  const currentPage = ref<Page | null>(null)
  const settings = reactive<Setting>({})
  const styling = reactive<Styling>({})
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchPages = async () => {
    try {
      loading.value = true
      error.value = null
      const response = await axios.get('/api/cms/pages')
      pages.value = response.data
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch pages'
    } finally {
      loading.value = false
    }
  }

  const fetchPage = async (slug: string) => {
    try {
      loading.value = true
      error.value = null
      const response = await axios.get(`/api/cms/pages/${slug}/data`)
      currentPage.value = response.data.page
      Object.assign(settings, response.data.settings)
      Object.assign(styling, response.data.styling)
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch page'
    } finally {
      loading.value = false
    }
  }

  const fetchSettings = async (group?: string) => {
    try {
      loading.value = true
      error.value = null
      const url = group ? `/api/cms/settings/${group}` : '/api/cms/settings'
      const response = await axios.get(url)
      Object.assign(settings, response.data)
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch settings'
    } finally {
      loading.value = false
    }
  }

  const fetchSetting = async (key: string, default_value: any = null) => {
    try {
      loading.value = true
      error.value = null
      const response = await axios.get(`/api/cms/setting/${key}`)
      return response.data.value ?? default_value
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch setting'
      return default_value
    } finally {
      loading.value = false
    }
  }

  const fetchStyling = async () => {
    try {
      loading.value = true
      error.value = null
      const response = await axios.get('/api/cms/styling')
      Object.assign(styling, response.data.styling)
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch styling'
    } finally {
      loading.value = false
    }
  }

  const getSetting = (key: string, default_value: any = null) => {
    return settings[key] ?? default_value
  }

  const getStyling = (key: string, default_value: any = null) => {
    return styling[key] ?? default_value
  }

  const getPageBySlug = (slug: string) => {
    return pages.value.find(page => page.slug === slug)
  }

  const getPublishedPages = () => {
    return pages.value.filter(page => page.is_published)
  }

  const getSortedPages = () => {
    return pages.value
      .filter(page => page.is_published)
      .sort((a, b) => a.sort_order - b.sort_order)
  }

  return {
    // State
    pages,
    currentPage,
    settings,
    styling,
    loading,
    error,

    // Methods
    fetchPages,
    fetchPage,
    fetchSettings,
    fetchSetting,
    fetchStyling,
    getSetting,
    getStyling,
    getPageBySlug,
    getPublishedPages,
    getSortedPages,
  }
}