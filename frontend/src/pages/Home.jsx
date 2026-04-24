import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import api from '@/api/axios'
import Slider from '@/components/Slider'
import { useSiteSettings } from '@/hooks/useSiteSettings'
import { SLIDE_BANNER_CODE, NOTICE_BOARD_CODE, REVIEW_BOARD_CODE, reviewBadgeStyle } from '@/js/pages/public/home.js'
import '@/css/pages/public/home.css'

function Home() {
    const navigate                      = useNavigate()
    const { settings }                  = useSiteSettings()
    const [mainBanner, setMainBanner]   = useState(null)
    const [notices, setNotices]         = useState([])
    const [reviews, setReviews]         = useState([])
    const [receptions, setReceptions]   = useState([])
    const [courseMap, setCourseMap]     = useState({})
    const [noticeIdx, setNoticeIdx]         = useState(0)
    const [animating, setAnimating]         = useState(false)
    const [receptionIdx, setReceptionIdx]   = useState(0)
    const [receptionAnim, setReceptionAnim] = useState(false)
    const [reviewSlideIdx, setReviewSlideIdx] = useState(0)
    const [teachers, setTeachers]             = useState([])
    const [products, setProducts]             = useState([])
    const reviewsPerSlide = 3

    // API 호출
    useEffect(() => {
        api.get(`/banners/${SLIDE_BANNER_CODE}`)
            .then(res => setMainBanner(res.data.data))
            .catch(() => {})

        api.get(`/boards/${NOTICE_BOARD_CODE}/posts`, { params: { limit: 10, is_main: 1 } })
            .then(res => {
                console.log('공지사항 첫번째:', res.data.data?.list?.[0])
                setNotices(res.data.data?.list ?? [])
            })
            .catch(() => {})

        api.get(`/boards/${REVIEW_BOARD_CODE}/posts`, { params: { limit: 20, is_main: 1 } })
            .then(res => setReviews(res.data.data?.list ?? []))
            .catch(() => {})

        api.get('/boards/reception/posts', { params: { limit: 20, is_main: 1 } })
            .then(res => setReceptions(res.data.data?.list ?? []))
            .catch(() => {})

        api.get('/products/categories', { params: { per_page: 200 } })
            .then(async res => {
                const d1 = res.data.data?.list ?? res.data.data ?? []
                const map = {}
                d1.forEach(c => { map[String(c.id)] = c.name })
                await Promise.all(d1.map(async c => {
                    const r = await api.get('/products/categories', {
                        params: { parent_id: c.id, per_page: 100 }
                    })
                    const d2 = r.data.data?.list ?? r.data.data ?? []
                    d2.forEach(c2 => { map[String(c2.id)] = c2.name })
                }))
                setCourseMap(map)
            })
            .catch(() => {})

        api.get('/managers/teachers')
            .then(res => setTeachers(res.data.data ?? []))
            .catch(() => {})

        api.get('/products', { params: { status: 'active', is_main: 1, limit: 6 } })
            .then(res => setProducts(res.data.data?.list ?? []))
            .catch(() => {})
    }, [])

    // 공지사항 자동 슬라이드
    useEffect(() => {
        if (notices.length <= 1) return
        const timer = setInterval(() => {
            setAnimating(true)
            setTimeout(() => {
                setNoticeIdx(prev => (prev + 1) % notices.length)
                setAnimating(false)
            }, 400)
        }, 3000)
        return () => clearInterval(timer)
    }, [notices])

    useEffect(() => {
        if (receptions.length <= 1) return
        const timer = setInterval(() => {
            setReceptionAnim(true)
            setTimeout(() => {
                setReceptionIdx(prev => (prev + 1) % receptions.length)
                setReceptionAnim(false)
            }, 400)
        }, 2500)
        return () => clearInterval(timer)
    }, [receptions])

    useEffect(() => {
        if (reviews.length <= 1) return
        const timer = setInterval(() => {
            setReviewSlideIdx(prev => (prev + 1) % reviews.length)
        }, 4000)
        return () => clearInterval(timer)
    }, [reviews])

    const currentNotice = notices.length > 0 ? notices[noticeIdx] : null
    const nextNotice    = notices.length > 1 ? notices[(noticeIdx + 1) % notices.length] : notices[0] ?? null
    const currentReception = receptions.length > 0 ? receptions[receptionIdx] : null
    const nextReception    = receptions.length > 1 ? receptions[(receptionIdx + 1) % receptions.length] : receptions[0] ?? null
    const visibleReviews   = reviews.slice(reviewSlideIdx * reviewsPerSlide, reviewSlideIdx * reviewsPerSlide + reviewsPerSlide)

    return (
        <div>
            {/* 슬라이더 */}
            <div className="home-slider-wrap">
                {mainBanner && <Slider banner={mainBanner} />}
            </div>

            {/* 공고 슬라이드 */}
            {notices.length > 0 && (
                <div className="home-notice-wrap">
                    <div className="home-notice-slider">
                        <div className={`home-notice-track${animating ? ' animate' : ''}`}>
                            <div
                                className="home-notice-item"
                                onClick={() => navigate(`/notice/${currentNotice?.id}`)}
                            >
                    <span
                        className="home-notice-badge"
                        style={{
                            background: currentNotice?.header?.color ?? '#fff3cd',
                            color     : '#fff',
                        }}
                    >
                        {currentNotice?.header?.name ?? '공고'}
                    </span>
                                {currentNotice?.title}
                            </div>
                            <div
                                className="home-notice-item"
                                onClick={() => navigate(`/notice/${nextNotice?.id}`)}
                            >
                    <span
                        className="home-notice-badge"
                        style={{
                            background: nextNotice?.header?.color ?? '#fff3cd',
                            color     : '#fff',
                        }}
                    >
                        {nextNotice?.header?.name ?? '공고'}
                    </span>
                                {nextNotice?.title}
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* 접수 현황 슬라이드 */}
            {receptions.length > 0 && (
                <div className="home-notice-wrap">
                    <div className="home-notice-slider">
                        <div className={`home-notice-track${receptionAnim ? ' animate' : ''}`}>
                            <div className="home-notice-item">
                                <span className="home-notice-badge" style={{ background: currentReception?.header?.color ?? '#eee', color: '#fff' }}>
                                    {currentReception?.header?.name ?? '대기'}
                                </span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#333' }}>{currentReception?.writer}</span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#555' }}>{courseMap[currentReception?.course_id] ?? '-'}</span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#888' }}>{currentReception?.created_at?.slice(0, 10)}</span>
                            </div>
                            <div className="home-notice-item">
                                <span className="home-notice-badge" style={{ background: nextReception?.header?.color ?? '#eee', color: '#fff' }}>
                                    {nextReception?.header?.name ?? '대기'}
                                </span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#333' }}>{nextReception?.writer}</span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#555' }}>{courseMap[nextReception?.course_id] ?? '-'}</span>
                                <span style={{ margin: '0 8px', color: '#ccc' }}>|</span>
                                <span style={{ fontSize: '0.8125rem', color: '#888' }}>{nextReception?.created_at?.slice(0, 10)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {/* CTA 바 */}
            <div className="home-cta-bar">
                <button
                    className="home-cta-bar-naver"
                    onClick={() => window.open(settings.naver_booking_url ?? '#', '_blank')}
                >
                    <span className="home-cta-bar-icon">N</span>
                    네이버 예약상담
                </button>
                <button
                    className="home-cta-bar-kakao"
                    onClick={() => window.open(settings.kakao_url ?? '#', '_blank')}
                >
                    <span className="home-cta-bar-icon home-cta-bar-icon-kakao">K</span>
                    1:1 카카오톡 상담
                </button>
                <div className="home-cta-bar-tel">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#1560bd" style={{ flexShrink: 0 }}>
                        <path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/>
                    </svg>
                    <span>{settings?.cs_tel1 ?? '02-2295-2616'}</span>
                </div>
            </div>

            {/* 후기 카드 섹션 */}
            {reviews.length > 0 && (
                <div className="home-review-section">
                    <div className="home-review-header">
                        <h2 className="home-review-title">학습자 후기</h2>
                        <p className="home-review-subtitle">함께하는 학습자 분들의 이야기</p>
                    </div>
                    <div className="home-review-carousel">
                        {reviews.map((item, i) => {
                            const total  = reviews.length
                            const diff   = ((i - reviewSlideIdx) % total + total) % total
                            let posClass = 'hidden'
                            if (diff === 0) posClass = 'center'
                            else if (diff === 1 || (reviewSlideIdx === total - 1 && i === 0)) posClass = 'right'
                            else if (diff === total - 1) posClass = 'left'

                            return (
                                <div key={i} className={`home-review-card ${posClass}`}>
                                    <div className="home-review-card-img-wrap">
                                        {item.thumbnail
                                            ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${item.thumbnail}`} alt="" />
                                            : <div style={{ width: '100%', height: '100%', background: '#f0f0f0' }} />
                                        }
                                        {(item.course_id || item.header) && (
                                            <span
                                                className="home-review-card-badge"
                                                style={{ background: item.header?.color ?? '#1560bd' }}
                                            >
                                                {courseMap[item.course_id] ?? item.header?.name ?? ''}
                                            </span>
                                        )}
                                    </div>
                                    <div className="home-review-card-body">
                                        <div className="home-review-card-rating">
                                            {'❤️'.repeat(Math.min(Math.round(Number(item.rating ?? 5)), 5))}
                                            <span>{Number(item.rating ?? 5).toFixed(1)}</span>
                                        </div>
                                        <p className="home-review-card-writer">🎓 {item.writer} 학습자님</p>
                                        <p className="home-review-card-content">
                                            {item.content?.replace(/<[^>]*>/g, '') ?? ''}
                                        </p>
                                    </div>
                                </div>
                            )
                        })}
                    </div>
                    <div className="home-review-dots">
                        {reviews.map((_, i) => (
                            <div
                                key={i}
                                className={`home-review-dot${i === reviewSlideIdx ? ' active' : ''}`}
                                onClick={() => setReviewSlideIdx(i)}
                            />
                        ))}
                    </div>
                </div>
            )}

            {/* 우수 담당자 */}
            {teachers.length > 0 && (
                <div className="home-teacher-section">
                    <div className="home-teacher-header">
                        <h2 className="home-teacher-title">우수 담당자</h2>
                        <p className="home-teacher-subtitle">이 달의 우수 담당자를 소개합니다</p>
                    </div>
                    {teachers.map(teacher => (
                        <div key={teacher.id} className="home-teacher-card">
                            <div className="home-teacher-img">
                                {teacher.profile_img
                                    ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${teacher.profile_img}`} alt={teacher.name} />
                                    : <div style={{ width: '100%', height: '100%', background: '#e0e0e0' }} />
                                }
                            </div>
                            <div className="home-teacher-info">
                                <p className="home-teacher-name">{teacher.name}</p>
                                <p className="home-teacher-introduce">{teacher.introduce ?? ''}</p>
                                <div className="home-teacher-btns">
                                    <button className="home-teacher-btn-outline">자세히 보기</button>
                                    <button className="home-teacher-btn-solid">상담하기</button>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            )}

            {/* 인기 교육과정 */}
            {products.length > 0 && (
                <div className="home-product-section">
                    <div className="home-product-header">
                        <div>
                            <h2 className="home-product-title">인기 교육과정</h2>
                            <p className="home-product-subtitle">가장 많이 찾는 교육과정은?</p>
                        </div>
                        <span className="home-product-more">자세히보기 &gt;</span>
                    </div>
                    <div className="home-product-card">
                        {products.map(product => (
                            <div key={product.id}>
                                <div className="home-product-img">
                                    {product.thumb_path || product.original_path
                                        ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${product.thumb_path || product.original_path}`} alt={product.name} />
                                        : <div style={{ width: '100%', height: '100%', background: '#e0e0e0' }} />
                                    }
                                </div>
                                <div className="home-product-body">
                                    <div className="home-product-name">
                                        <span>{product.name}</span>
                                    </div>
                                    {product.keyword && (
                                        <div className="home-product-tags">
                                            {product.keyword.split(',').map((tag, i) => (
                                                <span key={i} className="home-product-tag">{tag.trim()}</span>
                                            ))}
                                        </div>
                                    )}
                                    <button className="home-product-btn">자세히보기</button>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            )}
        </div>
    )
}

export default Home