import { useState, useEffect } from 'react'
import api from '@/api/axios'

// 특정 코드로 시작하는 settings 목록 가져오기
export function useSettingCodes(code, token) {
    const [options, setOptions] = useState([])

    useEffect(() => {
        if (!code || !token) return
        api.get(`/admin/settings/codes/by/${code}`, {
            headers: { Authorization: `Bearer ${token}` }
        }).then(res => {
            setOptions(res.data.data)  // 필터링 없이 전체 반환
        }).catch(console.error)
    }, [code, token])

    return options
}