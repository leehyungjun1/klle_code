import { useEffect, useState } from 'react'
import api from '@/api/axios'

export function useSiteSettings() {
    const [settings, setSettings] = useState({})
    const [loading, setLoading]   = useState(true)

    useEffect(() => {
        api.get('/admin/settings/site')
            .then(res => setSettings(res.data.data ?? {}))
            .catch(() => setSettings({}))
            .finally(() => setLoading(false))
    }, [])

    return { settings, loading }
}
