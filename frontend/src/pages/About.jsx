import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { useSiteSettings } from '@/hooks/useSiteSettings'
import api from '@/api/axios'
import '@/css/pages/public/about.css'

const FLOWS = [
    {
        title: '상담 및 설계',
        desc: '1:1 상담 및\n맞춤 학습계획 설계',
        path: 'M18 2a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6l-4 4V4a2 2 0 0 1 2-2h14z',
        active: true,
    },
    {
        title: '학습계획 점검',
        desc: '기간, 비용, 효율 등\n학습자 입장에서 최종 점검',
        path: 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9l2 2 4-4',
        active: false,
    },
    {
        title: '수강신청',
        desc: '수강신청 및 필요\n학습자료 제공',
        path: 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
        active: false,
    },
    {
        title: '1:1 관리',
        desc: '수업, 과제, 시험 등\n전문 담당자와 일정\n밀착 소통 관리',
        path: 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
        active: false,
    },
    {
        title: '행정절차',
        desc: '학습자등록, 학점/학위 등\n학점은행제 행정절차 안내',
        path: 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM14 2v6h6M16 13H8M16 17H8M10 9H8',
        active: false,
    },
    {
        title: '목표 달성',
        desc: '학위, 자격증 발급 등\n목표 과정 마무리',
        path: 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z',
        active: true,
    },
]

function About() {
    const navigate     = useNavigate()
    const { settings } = useSiteSettings()
    const [reviews, setReviews] = useState([])

    useEffect(() => {
        api.get('/boards/review/posts', { params: { limit: 3, is_about: 1 } })
            .then(res => setReviews(res.data.data?.list ?? []))
            .catch(() => {})
    }, [])

    useEffect(() => {
        if (!settings.kakao_map_key) return
        const script = document.createElement('script')
        script.src = `//dapi.kakao.com/v2/maps/sdk.js?appkey=${settings.kakao_map_key}&autoload=false`
        script.onload = () => {
            window.kakao.maps.load(() => {
                const container = document.getElementById('kakaoMap')
                if (!container) return
                const options = {
                    center: new window.kakao.maps.LatLng(37.5443, 127.0557),
                    level: 3,
                }
                const map = new window.kakao.maps.Map(container, options)
                const marker = new window.kakao.maps.Marker({
                    position: new window.kakao.maps.LatLng(37.5443, 127.0557),
                })
                marker.setMap(map)
            })
        }
        document.head.appendChild(script)
        return () => {
            if (document.head.contains(script)) document.head.removeChild(script)
        }
    }, [settings.kakao_map_key])

    return (
        <div id="about-page">

            {/* ===== SECTION 1. 히어로 ===== */}
            <section className="about-hero">
                <div className="hero-bg">
                    <img src="https://klle.co.kr/img/about/hero_bg.jpg" alt="한국평생교육관리센터" className="hero-img" />
                    <div className="hero-overlay" />
                </div>
                <div className="hero-content">
                    <p className="hero-sub">한국평생교육관리센터</p>
                    <h1 className="hero-title">학점은행제,<br />혼자 고민하지 마세요</h1>
                    <p className="hero-desc">한국평생교육관리센터가<br />처음부터 끝까지 함께합니다.</p>
                </div>
            </section>

            {/* ===== SECTION 2. 소개 텍스트 ===== */}
            <section className="about-intro" id="about-intro">
                <div className="about-container">
                    <div className="intro-text">
                        <p>많은 학습자들이<br />어디서부터 어떻게 시작해야 할지 몰라<br />시간과 비용을 낭비합니다.</p>
                        <p>한국평생교육관리센터는<br />단순한 안내가 아닌</p>
                        <p>학습자의 상황에 맞춰<br />처음부터 끝까지 함께 관리합니다.</p>
                    </div>
                </div>
            </section>

            {/* ===== SECTION 3. 6단계 플로우 ===== */}
            <section className="about-flow">
                <div className="about-container">
                    <div className="section-head flow-section-head">
                        <span className="section-sub">상담부터 수료까지</span>
                        <div className="section-title">6단계 완성 플로우</div>
                        <p className="section-desc">처음부터 끝까지 함께 하겠습니다.</p>
                    </div>
                    <div className="flow-rows-wrap">
                        {/* 1행 */}
                        <div className="flow-row">
                            {FLOWS.slice(0, 3).map((flow, i) => (
                                <div key={i} className="flow-item">
                                    <div className="flow-icon-row">
                                        <div className={`flow-circle${flow.active ? ' flow-circle--active' : ''}`}>
                                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"
                                                stroke={flow.active ? '#fff' : '#4a7ee6'}
                                                strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
                                                <path d={flow.path} />
                                            </svg>
                                        </div>
                                    </div>
                                    <h3 className="flow-title">{flow.title}</h3>
                                    <p className="flow-desc" style={{ whiteSpace: 'pre-line' }}>{flow.desc}</p>
                                </div>
                            ))}
                        </div>
                        {/* 2행 */}
                        <div className="flow-row">
                            {FLOWS.slice(3, 6).reverse().map((flow, i) => (
                                <div key={i} className="flow-item">
                                    <div className="flow-icon-row">
                                        <div className={`flow-circle${flow.active ? ' flow-circle--active' : ''}`}>
                                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none"
                                                stroke={flow.active ? '#fff' : '#4a7ee6'}
                                                strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
                                                <path d={flow.path} />
                                            </svg>
                                        </div>
                                    </div>
                                    <h3 className="flow-title">{flow.title}</h3>
                                    <p className="flow-desc" style={{ whiteSpace: 'pre-line' }}>{flow.desc}</p>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* ===== SECTION 4. 실제 학습자들의 이야기 ===== */}
            <section className="about-reviews">
                <div className="about-container">
                    <div className="section-head">
                        <h2 className="section-title">실제 학습자들의 이야기</h2>
                        <p className="section-desc">실제 후기가 증명합니다.</p>
                    </div>
                    {reviews.length > 0 ? (
                        <div className="review-stack">
                            {reviews.map((review, i) => (
                                <div key={i} className={`review-card review-card--${i}`}>
                                    <div className="review-header">
                                        <span className="review-author">{review.writer ?? '학습자'}</span>
                                        <span className="review-role">학습자님</span>
                                    </div>
                                    {review.rating && (
                                        <div className="review-rating">
                                            {[1,2,3,4,5].map(s => (
                                                <span key={s} style={{ color: s <= review.rating ? '#e53e3e' : '#ddd', fontSize: '1rem' }}>❤️</span>
                                            ))}
                                            <span className="review-rating-num">{Number(review.rating).toFixed(1)}</span>
                                        </div>
                                    )}
                                    <p className="review-content">{review.content?.replace(/<[^>]*>/g, '') ?? ''}</p>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <p className="review-empty">등록된 후기가 없습니다.</p>
                    )}
                </div>
            </section>

            {/* ===== SECTION 5. 전문 담당자 ===== */}
            <section className="about-manager">
                <div style={{ padding: '0 24px' }}>
                    <div className="manager-inner">
                        <div className="manager-img">
                            <img src="https://klle.co.kr/images/pages/about/manager_bg.jpg" alt="전문 담당자" />
                        </div>
                    </div>
                    <div className="manager-text">
                        <h2>전문 담당자가 함께 합니다</h2>
                        <p>경험과 노하우를 갖춘 담당자가<br />1:1로 상담을 도와드립니다</p>
                    </div>
                </div>
            </section>

            {/* ===== SECTION 6. CTA ===== */}
            <section className="about-cta">
                <div className="cta-logo">
                    <img src="https://klle.co.kr/images/pages/about/logo.jpg" alt="KLLE 한국평생교육관리센터" />
                </div>
                <p className="cta-text">
                    어렵고 복잡한 학점은행제,<br />
                    학습자들이 보다 쉽게 활용할 수 있도록<br />
                    시작과 끝을 돕겠습니다.
                </p>
                <div className="cta-btns">
                    <button
                        className="btn-cta btn-cta--white"
                        onClick={() => window.open(settings.naver_booking_url ?? '#', '_blank')}
                    >
                        네이버 예약 상담
                    </button>
                    <button
                        className="btn-cta btn-cta--yellow"
                        onClick={() => window.open(settings.kakao_url ?? '#', '_blank')}
                    >
                        카카오톡 상담
                    </button>
                </div>
            </section>

            {/* ===== SECTION 7. 오시는 길 ===== */}
            <section className="about-location">
                <div className="about-container">
                    <div className="location-head">
                        <p className="location-sub">CONTACT US</p>
                        <h2 className="location-title">한국평생관리교육센터 성수점 오시는 길</h2>
                        <div className="location-divider" />
                    </div>

                    {/* 카카오맵 */}
                    <div id="kakaoMap" className="location-map" />
                    <div className="location-map-btn-wrap">
                        <a
                            href="https://map.kakao.com/link/map/한국평생교육관리센터,37.5443,127.0557"
                            target="_blank"
                            rel="noreferrer"
                            className="location-map-btn"
                        >
                            지도에서 보기
                        </a>
                    </div>

                    {/* 정보 목록 */}
                    <ul className="location-info">
                        <li>
                            <div className="location-icon-wrap">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#183A9E" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div>
                                <strong>오시는 길</strong>
                                <p>{settings.company_address1 ?? '서울 성동구 성수일로4길 25 서울숲코오롱디지털타워 20층'}</p>
                            </div>
                        </li>
                        <li>
                            <div className="location-icon-wrap">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#183A9E" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <div>
                                <strong>업무시간</strong>
                                <p>{settings.cs_hours ?? '월-금 10:00-19:00 / 점심시간 13:00-14:00 (공휴일 휴무)'}</p>
                            </div>
                        </li>
                        <li>
                            <div className="location-icon-wrap">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#183A9E" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.41 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.78a16 16 0 0 0 5.33 5.33l.87-.87a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.92z"/>
                                </svg>
                            </div>
                            <div>
                                <strong>문의전화</strong>
                                <p>{settings.cs_tel1 ?? '02-2295-2616'} | {settings.cs_hours ?? '평일 10:00-19:00 (점심시간 13:00-14:00)'}</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

        </div>
    )
}

export default About
