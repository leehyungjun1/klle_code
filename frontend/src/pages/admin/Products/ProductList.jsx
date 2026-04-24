// src/pages/admin/products/ProductList.jsx
import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { useListData } from '@/hooks/useListData'
import { handleDeleteItem } from '@/utils/listActions'
import api from '@/api/axios'
import PageHeader from '@/components/admin/PageHeader'
import * as FC from '@/components/admin/FormComponents'
import * as LC from '@/components/admin/ListComponents'

const INITIAL_FILTER = {
    keyword     : '',
    status      : '',
    category_id1: '',
    page        : 1,
    per_page    : 20,
}

const STATUS_MAP = {
    draft    : { label: '임시저장', class: 'bg-gray-100 text-gray-500' },
    active   : { label: '판매중',   class: 'bg-green-100 text-green-600' },
    inactive : { label: '판매중지', class: 'bg-red-100 text-red-500' },
}

function ProductList() {
    const navigate = useNavigate()
    const [cats1, setCats1] = useState([])

    const {
        list, total, lastPage, loading,
        filter, setFilter,
        refetch,
        handleFilterChange,
        handleSearch,
        handleReset,
        handlePageChange,
        handlePerPageChange,
    } = useListData('/admin/products', INITIAL_FILTER)

    useEffect(() => {
        api.get('/admin/products/categories', {
            params: { depth: 0, is_active: 1, per_page: 100 }
        }).then(res => setCats1(res.data.data.list)).catch(() => {})
    }, [])

    const handleDelete = (id, name) => {
        handleDeleteItem({
            api,
            url: `/admin/products/${id}`,
            label: name,
            onSuccess: refetch,
        })
    }

    // 상태 일괄 변경
    const handleStatusChange = async (id, status) => {
        try {
            await api.put(`/admin/products/${id}`, { status })
            refetch()
        } catch {
            //
        }
    }

    return (
        <div>
            <PageHeader
                title="상품 목록"
                breadcrumbs={[
                    { label: '상품관리' },
                    { label: '상품 목록' },
                ]}
                actions={
                    <button
                        onClick={() => navigate('/admin/products/create')}
                        className="bg-orange-500 text-white text-sm px-4 py-1.5 rounded hover:bg-orange-600"
                    >
                        + 상품 등록
                    </button>
                }
            />

            {/* 검색 필터 */}
            <div className="bg-white rounded-lg shadow p-4 mb-4 space-y-4">
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div className="space-y-3">
                        <div>
                            <label className="block text-xs text-gray-500 mb-1">검색어</label>
                            <input
                                type="text"
                                name="keyword"
                                value={filter.keyword}
                                onChange={handleFilterChange}
                                onKeyDown={(e) => e.key === 'Enter' && handleSearch()}
                                placeholder="상품명 또는 상품코드"
                                className={FC.inputClass}
                            />
                        </div>
                        <div>
                            <label className="block text-xs text-gray-500 mb-1">카테고리</label>
                            <select
                                name="category_id1"
                                value={filter.category_id1}
                                onChange={handleFilterChange}
                                className={FC.selectClass + ' w-full'}
                            >
                                <option value="">전체</option>
                                {cats1.map(c => (
                                    <option key={c.id} value={c.id}>{c.name}</option>
                                ))}
                            </select>
                        </div>
                    </div>
                    <div className="space-y-3">
                        <div>
                            <label className="block text-xs text-gray-500 mb-1">판매상태</label>
                            <select
                                name="status"
                                value={filter.status}
                                onChange={handleFilterChange}
                                className={FC.selectClass + ' w-full'}
                            >
                                <option value="">전체</option>
                                <option value="draft">임시저장</option>
                                <option value="active">판매중</option>
                                <option value="inactive">판매중지</option>
                            </select>
                        </div>
                        <div className="flex items-end gap-2">
                            <button onClick={handleSearch} className="bg-orange-500 text-white text-sm px-4 py-1.5 rounded hover:bg-orange-600">
                                검색
                            </button>
                            <button onClick={handleReset} className="bg-gray-200 text-gray-700 text-sm px-4 py-1.5 rounded hover:bg-gray-300">
                                초기화
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {/* 리스트 */}
            <div className="bg-white rounded-lg shadow overflow-hidden">
                <LC.ListHeader
                    total={total}
                    keyword={filter.keyword}
                    perPage={filter.per_page}
                    onPerPageChange={handlePerPageChange}
                />
                <div className="overflow-x-auto">
                    <table className="w-full text-sm">
                        <thead className="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">No</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">이미지</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">상품명</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">상품코드</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">카테고리</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">판매가</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">재고</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">상태</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">등록일</th>
                            <th className="px-4 py-3 text-left text-xs font-medium text-gray-500">관리</th>
                        </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-100">
                        {loading ? (
                            <tr><td colSpan="10" className="px-4 py-8 text-center text-gray-400">로딩 중...</td></tr>
                        ) : list.length === 0 ? (
                            <tr><td colSpan="10" className="px-4 py-8 text-center text-gray-400">상품이 없습니다.</td></tr>
                        ) : list.map((item, index) => (
                            <tr
                                key={item.id}
                                className="hover:bg-gray-50 cursor-pointer"
                                onClick={() => navigate(`/admin/products/${item.id}`)}
                            >
                                <td className="px-4 py-3 text-gray-400 text-xs">
                                    {total - (filter.page - 1) * filter.per_page - index}
                                </td>
                                <td className="px-4 py-3" onClick={e => e.stopPropagation()}>
                                    {item.thumb_path || item.original_path ? (
                                        <img
                                            src={`${import.meta.env.VITE_STORAGE_URL}/${item.thumb_path || item.original_path}`}
                                            alt={item.name}
                                            className="w-10 h-10 object-cover rounded"
                                        />
                                    ) : (
                                        <div className="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-gray-300 text-xs">
                                            No
                                        </div>
                                    )}
                                </td>
                                <td className="px-4 py-3 font-medium max-w-xs truncate">
                                    {item.name}
                                </td>
                                <td className="px-4 py-3 text-gray-500 text-xs">{item.code}</td>
                                <td className="px-4 py-3 text-gray-500 text-xs">{item.cat1_name || '-'}</td>
                                <td className="px-4 py-3 text-gray-700">
                                    {Number(item.sale_price).toLocaleString()} 원
                                </td>
                                <td className="px-4 py-3 text-gray-500 text-xs">
                                    {item.stock_type === 'unlimited' ? '무한정' : `${Number(item.stock).toLocaleString()}개`}
                                </td>
                                <td className="px-4 py-3" onClick={e => e.stopPropagation()}>
                                    <select
                                        value={item.status}
                                        onChange={(e) => handleStatusChange(item.id, e.target.value)}
                                        className={`text-xs px-2 py-1 rounded border-0 font-medium cursor-pointer ${STATUS_MAP[item.status]?.class}`}
                                    >
                                        <option value="draft">임시저장</option>
                                        <option value="active">판매중</option>
                                        <option value="inactive">판매중지</option>
                                    </select>
                                </td>
                                <td className="px-4 py-3 text-gray-400 text-xs">
                                    {item.created_at?.slice(0, 10)}
                                </td>
                                <td className="px-4 py-3" onClick={e => e.stopPropagation()}>
                                    <div className="flex items-center gap-2">
                                        <button
                                            onClick={() => navigate(`/admin/products/${item.id}`)}
                                            className="text-xs bg-gray-500 text-white px-2 py-1 rounded hover:bg-gray-600"
                                        >
                                            상세
                                        </button>
                                        <button
                                            onClick={() => navigate(`/admin/products/${item.id}?mode=edit`)}
                                            className="text-xs bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600"
                                        >
                                            수정
                                        </button>
                                        <button
                                            onClick={() => handleDelete(item.id, item.name)}
                                            className="text-xs bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
                                        >
                                            삭제
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        ))}
                        </tbody>
                    </table>
                </div>
                <LC.Pagination
                    page={filter.page}
                    lastPage={lastPage}
                    total={total}
                    onPageChange={handlePageChange}
                />
            </div>
        </div>
    )
}

export default ProductList