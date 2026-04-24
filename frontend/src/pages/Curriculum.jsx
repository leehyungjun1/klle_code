import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import api from '@/api/axios'
import '@/css/pages/public/curriculum.css'

function Curriculum() {
    const navigate = useNavigate()
    const [contentsProducts, setContentsProducts] = useState([])  // 신규 및 인기과정
    const [allProducts, setAllProducts]           = useState([])  // 전체 상품
    const [categories, setCategories]             = useState([])  // 1차 카테고리
    const [selectedCat, setSelectedCat]           = useState('')  // 선택된 카테고리
    const [keyword, setKeyword]                   = useState('')  // 검색어
    const [searchInput, setSearchInput]           = useState('')  // 검색 입력값
    const [contentsIdx, setContentsIdx]           = useState(0)   // 슬라이드 인덱스
    const [contentsAnim, setContentsAnim]         = useState(true)

    useEffect(() => {
        // 컨텐츠 노출 상품 (신규 및 인기과정 슬라이드)
        api.get('/products', { params: { is_contents: 1, status: 'active', per_page: 10 } })
            .then(res => setContentsProducts(res.data.data?.list ?? []))
            .catch(() => {})

        // 1차 카테고리
        api.get('/products/categories', { params: { depth: 0, per_page: 100 } })
            .then(res => setCategories(res.data.data?.list ?? res.data.data ?? []))
            .catch(() => {})
    }, [])

    // 카테고리 또는 검색어 변경시 상품 로드
    useEffect(() => {
        const params = { status: 'active', per_page: 20 }
        if (selectedCat) params.category_id1 = selectedCat
        if (keyword)     params.keyword = keyword
        api.get('/products', { params })
            .then(res => setAllProducts(res.data.data?.list ?? []))
            .catch(() => {})
    }, [selectedCat, keyword])

    // 슬라이드 자동
    useEffect(() => {
        if (contentsProducts.length <= 1) return
        const timer = setInterval(() => {
            setContentsAnim(false)
            setTimeout(() => {
                setContentsIdx(prev => (prev + 1) % contentsProducts.length)
                setContentsAnim(true)
            }, 300)
        }, 4000)
        return () => clearInterval(timer)
    }, [contentsProducts])

    const currentProduct = contentsProducts[contentsIdx]

    const handleSearch = (e) => {
        e.preventDefault()
        setKeyword(searchInput)
    }

    return (
        <div className="curriculum-wrap">

            {/* ===== 신규 및 인기과정 슬라이드 ===== */}
            {contentsProducts.length > 0 && (
                <div className="curriculum-featured">
                    <h2 className="curriculum-featured-title">신규 및 인기과정</h2>
                    <div className={`curriculum-featured-card${contentsAnim ? ' show' : ''}`}>
                        <div className="curriculum-featured-img">
                            {currentProduct?.thumb_path || currentProduct?.original_path
                                ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${currentProduct.thumb_path || currentProduct.original_path}`} alt={currentProduct.name} />
                                : <div className="curriculum-featured-img-placeholder" />
                            }
                        </div>
                        <div className="curriculum-featured-body">
                            <h3 className="curriculum-featured-name">{currentProduct?.name}</h3>
                            {currentProduct?.keyword && (
                                <div className="curriculum-featured-tags">
                                    {currentProduct.keyword.split(',').map((tag, i) => (
                                        <span key={i} className="curriculum-tag">{tag.trim()}</span>
                                    ))}
                                </div>
                            )}
                            <button
                                className="curriculum-featured-btn"
                                onClick={() => navigate(`/curriculum/${currentProduct?.id}`)}
                            >
                                자세히보기
                            </button>
                        </div>
                    </div>
                    {/* 슬라이드 닷 */}
                    <div className="curriculum-featured-dots">
                        {contentsProducts.map((_, i) => (
                            <div
                                key={i}
                                className={`curriculum-dot${i === contentsIdx ? ' active' : ''}`}
                                onClick={() => setContentsIdx(i)}
                            />
                        ))}
                    </div>
                </div>
            )}

            {/* ===== 검색바 ===== */}
            <div className="curriculum-search-wrap">
                <form onSubmit={handleSearch} className="curriculum-search-form">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#aaa" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="교육과정 검색"
                        value={searchInput}
                        onChange={e => setSearchInput(e.target.value)}
                    />
                </form>
            </div>

            {/* ===== 카테고리 탭 ===== */}
            <div className="curriculum-tabs">
                <button
                    className={`curriculum-tab${selectedCat === '' ? ' active' : ''}`}
                    onClick={() => setSelectedCat('')}
                >
                    전체
                </button>
                {categories.map(cat => (
                    <button
                        key={cat.id}
                        className={`curriculum-tab${selectedCat === String(cat.id) ? ' active' : ''}`}
                        onClick={() => setSelectedCat(String(cat.id))}
                    >
                        {cat.name}
                    </button>
                ))}
            </div>

            {/* ===== 상품 그리드 ===== */}
            <div className="curriculum-grid">
                {allProducts.length === 0 ? (
                    <p className="curriculum-empty">등록된 교육과정이 없습니다.</p>
                ) : (
                    allProducts.map(product => (
                        <div
                            key={product.id}
                            className="curriculum-card"
                            onClick={() => navigate(`/curriculum/${product.id}`)}
                        >
                            <div className="curriculum-card-img">
                                {product.thumb_path || product.original_path
                                    ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${product.thumb_path || product.original_path}`} alt={product.name} />
                                    : <div className="curriculum-card-img-placeholder" />
                                }
                            </div>
                            <div className="curriculum-card-body">
                                <h3 className="curriculum-card-name">{product.name}</h3>
                                {product.keyword && (
                                    <div className="curriculum-card-tags">
                                        {product.keyword.split(',').slice(0, 3).map((tag, i) => (
                                            <span key={i} className="curriculum-tag">{tag.trim()}</span>
                                        ))}
                                    </div>
                                )}
                            </div>
                        </div>
                    ))
                )}
            </div>

        </div>
    )
}

export default Curriculum
