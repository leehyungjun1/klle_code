// src/pages/admin/products/ProductImageSizes.jsx
import { useState, useEffect } from 'react'
import api from '@/api/axios'
import PageHeader from '@/components/admin/PageHeader'
import * as FC from '@/components/admin/FormComponents'
import { showAlert } from '@/utils/modal'

const IMAGE_FIELDS = [
    { key: 'original',   label: '원본 이미지',    desc: '상품 대표 원본' },
    { key: 'zoom',       label: '확대 이미지',    desc: '상세페이지 확대' },
    { key: 'detail',     label: '상세 이미지',    desc: '상세페이지 대표' },
    { key: 'thumb',      label: '썸네일 이미지',  desc: '목록 썸네일' },
    { key: 'list',       label: '리스트 이미지',  desc: '상품 목록' },
    { key: 'list_group', label: '리스트 그룹형',  desc: '그룹형 목록' },
    { key: 'simple',     label: '심플 이미지',    desc: '심플 레이아웃' },
    { key: 'add_list1',  label: '추가 리스트1',   desc: '추가 목록용 1' },
    { key: 'add_list2',  label: '추가 리스트2',   desc: '추가 목록용 2' },
    { key: 'add1',       label: '추가 이미지1',   desc: '추가 이미지 1' },
    { key: 'add2',       label: '추가 이미지2',   desc: '추가 이미지 2' },
]

const INITIAL_FORM = IMAGE_FIELDS.reduce((acc, { key }) => {
    acc[`${key}_width`]  = ''
    acc[`${key}_height`] = ''
    return acc
}, {})

function ProductImageSizes() {
    const [form, setForm]         = useState(INITIAL_FORM)
    const [loading, setLoading]   = useState(false)
    const [fetching, setFetching] = useState(true)

    useEffect(() => {
        api.get('/admin/products/image-sizes')
            .then(res => {
                const list = res.data.data || []

                // ✅ 배열 → { original_width: 1000, original_height: 1000, ... } 변환
                const converted = list.reduce((acc, item) => {
                    acc[`${item.image_type}_width`]  = item.width  ?? ''
                    acc[`${item.image_type}_height`] = item.height ?? ''
                    return acc
                }, {})

                setForm(prev => ({ ...prev, ...converted }))
            })
            .catch(() => showAlert('error', '오류', '이미지 사이즈 정보를 불러오지 못했습니다.'))
            .finally(() => setFetching(false))
    }, [])

    const handleChange = (e) => {
        const { name, value } = e.target
        // 숫자만 허용
        if (value !== '' && !/^\d+$/.test(value)) return
        setForm(prev => ({ ...prev, [name]: value }))
    }

    const handleSubmit = async () => {
        setLoading(true)
        try {
            await api.post('/admin/products/image-sizes', form)
            showAlert('success', '저장 완료', '이미지 사이즈 설정이 저장되었습니다.')
        } catch (err) {
            showAlert('error', '오류', err.response?.data?.message || '저장에 실패했습니다.')
        } finally {
            setLoading(false)
        }
    }

    if (fetching) {
        return <div className="flex items-center justify-center p-20 text-gray-400">로딩 중...</div>
    }

    return (
        <div>
            <PageHeader
                title="이미지 사이즈 설정"
                breadcrumbs={[
                    { label: '상품관리' },
                    { label: '이미지 사이즈 설정' },
                ]}
                actions={
                    <button
                        onClick={handleSubmit}
                        disabled={loading}
                        className="bg-orange-500 text-white text-sm px-4 py-1.5 rounded hover:bg-orange-600 disabled:opacity-50"
                    >
                        {loading ? '처리 중...' : '저장'}
                    </button>
                }
            />

            <div className="bg-white rounded-lg shadow p-4">
                <h2 className="text-sm font-bold text-gray-700 bg-gray-50 px-3 py-2 rounded mb-1">
                    이미지 종류별 사이즈 (단위: px, 0 또는 빈값 = 제한없음)
                </h2>

                <div className="overflow-x-auto">
                    <table className="w-full text-sm mt-2">
                        <thead>
                            <tr className="border-b border-gray-200">
                                <th className="text-left text-xs font-medium text-gray-500 py-2 pr-4 w-36">이미지 종류</th>
                                <th className="text-left text-xs font-medium text-gray-500 py-2 pr-4 w-40 hidden sm:table-cell">설명</th>
                                <th className="text-left text-xs font-medium text-gray-500 py-2 pr-4 w-36">가로 (Width)</th>
                                <th className="text-left text-xs font-medium text-gray-500 py-2">세로 (Height)</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-100">
                            {IMAGE_FIELDS.map(({ key, label, desc }) => (
                                <tr key={key} className="hover:bg-gray-50">
                                    <td className="py-2.5 pr-4">
                                        <span className="font-medium text-gray-700">{label}</span>
                                    </td>
                                    <td className="py-2.5 pr-4 text-gray-400 text-xs hidden sm:table-cell">
                                        {desc}
                                    </td>
                                    <td className="py-2.5 pr-4">
                                        <div className="flex items-center gap-1">
                                            <input
                                                type="text"
                                                name={`${key}_width`}
                                                value={form[`${key}_width`] ?? ''}
                                                onChange={handleChange}
                                                placeholder="0"
                                                maxLength={5}
                                                className="w-24 border border-gray-300 rounded px-3 py-1.5 text-sm text-right focus:outline-none focus:border-blue-400"
                                            />
                                            <span className="text-xs text-gray-400 shrink-0">px</span>
                                        </div>
                                    </td>
                                    <td className="py-2.5">
                                        <div className="flex items-center gap-1">
                                            <input
                                                type="text"
                                                name={`${key}_height`}
                                                value={form[`${key}_height`] ?? ''}
                                                onChange={handleChange}
                                                placeholder="0"
                                                maxLength={5}
                                                className="w-24 border border-gray-300 rounded px-3 py-1.5 text-sm text-right focus:outline-none focus:border-blue-400"
                                            />
                                            <span className="text-xs text-gray-400 shrink-0">px</span>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <div className="flex justify-end mt-4 pt-4 border-t border-gray-100">
                    <button
                        onClick={handleSubmit}
                        disabled={loading}
                        className="bg-orange-500 text-white text-sm px-6 py-2 rounded hover:bg-orange-600 disabled:opacity-50"
                    >
                        {loading ? '처리 중...' : '저장'}
                    </button>
                </div>
            </div>
        </div>
    )
}

export default ProductImageSizes
