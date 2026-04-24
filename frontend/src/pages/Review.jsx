import { useState, useEffect } from 'react'
import api from '@/api/axios'
import '@/css/pages/public/review.css'

function Review() {
    const [noticeReviews, setNoticeReviews]   = useState([])
    const [reviews, setReviews]               = useState([])
    const [categories, setCategories]         = useState([])
    const [planners, setPlanners]             = useState([])
    const [slideIdx, setSlideIdx]             = useState(0)
    const [slideAnim, setSlideAnim]           = useState(true)
    const [selectedCat, setSelectedCat]       = useState('')
    const [searchType, setSearchType]         = useState('all')
    const [searchInput, setSearchInput]       = useState('')
    const [keyword, setKeyword]               = useState('')
    const [page, setPage]                     = useState(1)
    const [total, setTotal]                   = useState(0)
    const [loading, setLoading]               = useState(false)
    const PER_PAGE = 10

    useEffect(() => {
        // 공지 후기 (is_notice=1)
        api.get('/boards/review/posts', { params: { is_notice: 1, limit: 10 } })
            .then(res => setNoticeReviews(res.data.data?.list ?? []))
            .catch(() => {})

        // 상품 1차 카테고리
        api.get('/products/categories', { params: { depth: 0, per_page: 100 } })
            .then(res => setCategories(res.data.data?.list ?? res.data.data ?? []))
            .catch(() => {})

        // 담당자 목록
        api.get('/managers/planners')
            .then(res => setPlanners(res.data.data ?? []))
            .catch(() => {})
    }, [])

    // 자동 슬라이드
    useEffect(() => {
        if (noticeReviews.length <= 1) return
        const timer = setInterval(() => {
            setSlideAnim(false)
            setTimeout(() => {
                setSlideIdx(prev => (prev + 1) % noticeReviews.length)
                setSlideAnim(true)
            }, 300)
        }, 4000)
        return () => clearInterval(timer)
    }, [noticeReviews])

    // 후기 목록 로드
    const fetchReviews = async (newPage = 1, reset = false) => {
        setLoading(true)
        try {
            const params = {
                per_page : PER_PAGE,
                page     : newPage,
                is_use   : 1,
            }
            if (keyword) {
                if (searchType === 'course')  params.keyword = keyword
                if (searchType === 'planner') params.writer = keyword
                if (searchType === 'all')     params.keyword = keyword
            }
            if (selectedCat) params.course_category = selectedCat

            const res = await api.get('/boards/review/posts', { params })
            const list = res.data.data?.list ?? []
            setTotal(res.data.data?.total ?? 0)
            if (reset) {
                setReviews(list)
            } else {
                setReviews(prev => [...prev, ...list])
            }
            setPage(newPage)
        } catch {}
        setLoading(false)
    }

    useEffect(() => {
        fetchReviews(1, true)
    }, [selectedCat, keyword, searchType])

    const currentNotice = noticeReviews[slideIdx]

    const handleSearch = (e) => {
        e.preventDefault()
        setKeyword(searchInput)
    }

    const hasMore = reviews.length < total

    return (
        <div className="review-page-wrap">

            {/* ===== 상단 공지 슬라이드 ===== */}
            {noticeReviews.length > 0 && (
                <div className="review-notice-section">
                    <h2 className="review-notice-title">
                        이달의 우수 <span className="review-notice-highlight">학습자</span> 후기
                    </h2>
                    <div className={`review-notice-card${slideAnim ? ' show' : ''}`}>
                        {/* 왼쪽: 텍스트 */}
                        <div className="review-notice-left">
                            {currentNotice?.header && (
                                <span
                                    className="review-notice-badge"
                                    style={{ background: currentNotice.header.color ?? '#1560bd', color: '#fff' }}
                                >
                                    {currentNotice.header.name}
                                </span>
                            )}
                            <div className="review-notice-meta">
                                <span className="review-notice-writer">🎓 {currentNotice?.writer} 학습자님</span>
                                {currentNotice?.admin_name && (
                                    <span className="review-notice-admin">| 담당자 {currentNotice.admin_name}</span>
                                )}
                            </div>
                            {currentNotice?.rating && (
                                <div className="review-notice-rating">
                                    {[1,2,3,4,5].map(s => (
                                        <span key={s} style={{ color: s <= currentNotice.rating ? '#e53e3e' : '#ddd' }}>❤</span>
                                    ))}
                                </div>
                            )}
                            <p className="review-notice-content">
                                {currentNotice?.content?.replace(/<[^>]*>/g, '') ?? ''}
                            </p>
                            <p className="review-notice-date">{currentNotice?.created_at?.slice(0, 10)}</p>
                        </div>
                        {/* 오른쪽: 이미지 */}
                        {currentNotice?.thumbnail && (
                            <div className="review-notice-right">
                                <img
                                    src={`${import.meta.env.VITE_STORAGE_URL}/${currentNotice.thumbnail}`}
                                    alt=""
                                />
                            </div>
                        )}
                    </div>
                    {noticeReviews.length > 1 && (
                        <div className="review-notice-dots">
                            {noticeReviews.map((_, i) => (
                                <div
                                    key={i}
                                    className={`review-notice-dot${i === slideIdx ? ' active' : ''}`}
                                    onClick={() => setSlideIdx(i)}
                                />
                            ))}
                        </div>
                    )}
                </div>
            )}

            {/* ===== KLLE REVIEW ===== */}
            <div className="review-list-section">
                <h2 className="review-list-title">KLLE REVIEW</h2>
                <p className="review-list-sub">센터 학습자님 리얼 후기</p>

                {/* 필터 */}
                <div className="review-filter-wrap">
                    <div className="review-filter-row">
                        <select
                            value={searchType}
                            onChange={e => setSearchType(e.target.value)}
                            className="review-select"
                        >
                            <option value="all">전체</option>
                            <option value="course">과정</option>
                            <option value="planner">담당자</option>
                        </select>
                        <form onSubmit={handleSearch} className="review-search-form">
                            <input
                                type="text"
                                placeholder="검색어를 입력해주세요."
                                value={searchInput}
                                onChange={e => setSearchInput(e.target.value)}
                            />
                            <button type="submit">검색</button>
                        </form>
                    </div>
                    {/* 카테고리 태그 */}
                    <div className="review-cat-tags">
                        <button
                            className={`review-cat-tag${selectedCat === '' ? ' active' : ''}`}
                            onClick={() => setSelectedCat('')}
                        >
                            전체
                        </button>
                        {categories.map(cat => (
                            <button
                                key={cat.id}
                                className={`review-cat-tag${selectedCat === String(cat.id) ? ' active' : ''}`}
                                onClick={() => setSelectedCat(String(cat.id))}
                            >
                                {cat.name}
                            </button>
                        ))}
                    </div>
                </div>

                {/* 후기 목록 */}
                <div className="review-list">
                    {reviews.length === 0 && !loading ? (
                        <p className="review-empty">등록된 후기가 없습니다.</p>
                    ) : (
                        reviews.map((item, i) => (
                            <div key={i} className="review-item">
                                <div className="review-item-img">
                                    {item.thumbnail
                                        ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${item.thumbnail}`} alt="" />
                                        : <div className="review-item-img-placeholder" />
                                    }
                                </div>
                                <div className="review-item-info">
                                    <p className="review-item-title">{item.title}</p>
                                    <p className="review-item-meta">
                                        {item.writer}
                                        {item.admin_name && <span> | {item.admin_name} 담당자</span>}
                                    </p>
                                </div>
                                <p className="review-item-date">{item.created_at?.slice(0, 10)}</p>
                            </div>
                        ))
                    )}
                </div>

                {/* 더보기 */}
                {hasMore && (
                    <button
                        className="review-more-btn"
                        onClick={() => fetchReviews(page + 1)}
                        disabled={loading}
                    >
                        {loading ? '로딩 중...' : '더 보기'}
                    </button>
                )}
            </div>

        </div>
    )
}

export default Review
