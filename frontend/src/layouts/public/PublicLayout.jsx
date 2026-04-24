import { useNavigate, useLocation } from 'react-router-dom'
import { useSiteSettings } from '@/hooks/useSiteSettings'
import { navItems, openUrl } from '@/js/layouts/public/PublicLayout.js'
import '@/css/layouts/public/PublicLayout.css'

console.log('PublicLayout CSS loaded')

const LogoSvg = ({ size = 62 }) => (
    <svg width={size} height={size} viewBox="0 0 62 62" fill="none">
        <circle cx="31" cy="31" r="29" stroke="#1560bd" strokeWidth="2.5" fill="white"/>
        <circle cx="31" cy="31" r="20" stroke="#1560bd" strokeWidth="2.5" fill="none"/>
        <circle cx="20" cy="20" r="9" fill="#1560bd"/>
        <circle cx="20" cy="20" r="5" fill="white"/>
        <circle cx="20" cy="20" r="2" fill="#1560bd"/>
    </svg>
)

const PublicLayout = ({ children }) => {
    const navigate     = useNavigate()
    const location     = useLocation()
    const { settings } = useSiteSettings()

    const storageUrl = import.meta.env.VITE_STORAGE_URL
    const logoSrc    = settings.logo ? `${storageUrl}/${settings.logo}` : null
    const siteName   = settings.site_name ?? '한국평생교육관리센터'
    const csTel      = settings.cs_tel1  ?? '02-2295-2616'
    const csHours    = settings.cs_hours ?? '평일 10 ~ 19시 / 점심 13 ~ 14시 (주말·공휴일 휴무)'

    return (
        <div className="klle-outer">
            <div className="klle-wrap">

                {/* ===== 왼쪽 고정 사이드바 ===== */}
                <aside className="klle-sidebar">

                    {/* 상단 영역 */}
                    <div className="klle-sidebar-top">
                        {/* 로고 */}
                        <div className="klle-sidebar-logo">
                            {logoSrc && <img src={logoSrc} alt={siteName} />}
                        </div>

                        {/* 소개 텍스트 */}
                        <div className="klle-sidebar-intro">
                            <p className="klle-sidebar-sub">
                                첫 시작인 중요한 <strong>학점은행제</strong>
                            </p>
                            <p className="klle-sidebar-desc">
                                학습자의 입장에서 고민하고<br />
                                목표 달성까지 함께합니다
                            </p>
                        </div>

                        {/* 세로 구분선 */}
                        <div className="klle-sidebar-divider" />
                    </div>

                    {/* 하단 타이틀 */}
                    <div className="klle-sidebar-title">
                        <p>신뢰할 수 있는 파트너</p>
                        <p className="klle-sidebar-title-blue">한국평생교육센터</p>
                    </div>

                </aside>

                {/* ===== 오른쪽 메인 ===== */}
                <div className="klle-main">

                    {/* 헤더 */}
                    <header className="klle-header">
                        {/* 상단: 로고 중앙 */}
                        <div className="klle-header-top">
                            <div className="klle-header-logo" onClick={() => navigate('/')}>
                                {logoSrc && <img src={logoSrc} alt={siteName} />}
                            </div>
                        </div>

                        {/* 하단: 네비 중앙 */}
                        <nav className="klle-nav">
                            {navItems.map(item => (
                                <div
                                    key={item.path}
                                    className={`klle-nav-item${location.pathname === item.path ? ' active' : ''}`}
                                    onClick={() => navigate(item.path)}
                                >
                                    {item.label}
                                </div>
                            ))}
                        </nav>
                    </header>

                    {/* 스크롤 콘텐츠 */}
                    <main className="klle-scroll">
                        {children}
                    </main>

                    {/* 푸터 */}
                    <footer className="klle-footer">
                        <div className="klle-footer-info">
                            <p>
                                {settings.company_name ?? '(주)한국평생교육관리센터'} | 대표: {settings.company_ceo ?? '이준희'}<br />
                                사업자등록번호: {settings.company_reg_no ?? '778-10-02605'}<br />
                                주소: {settings.company_address1 ?? '서울 성동구 성수일로4길 25 서울숲코오롱디지털타워 20층'}
                            </p>
                            <p>
                                대표전화: {settings.cs_tel1 ?? '02-2295-2616'}<br />
                                개인정보관리책임자: {settings.company_ceo ?? '이준희'} ({settings.company_email ?? ''})
                            </p>
                            <p className="klle-footer-copy">
                                Copyright © Korea Lifelong Edu management center. ALL Rights Reserved.
                            </p>
                        </div>
                        <div className="klle-footer-social">
                            {[
                                { img: 'https://klle.co.kr/images/banner/main_kakao.png',  alt: '카카오' },
                                { img: 'https://klle.co.kr/images/banner/main_naver.png',  alt: '네이버' },
                                { img: 'https://klle.co.kr/images/banner/main_bolt.png',   alt: '볼트' },
                                { img: 'https://klle.co.kr/images/banner/main_carrot.png', alt: '당근' },
                                { img: 'https://klle.co.kr/images/banner/main_insta.png',  alt: '인스타' },
                                { img: 'https://klle.co.kr/images/banner/main_youtube.png',alt: '유튜브' },
                                { img: 'https://klle.co.kr/images/banner/main_tictok.png', alt: '틱톡' },
                            ].map((s, i) => (
                                <a key={i} href="#">
                                    <img src={s.img} alt={s.alt} />
                                </a>
                            ))}
                        </div>
                    </footer>
                </div>

            </div>
        </div>
    )
}

export default PublicLayout