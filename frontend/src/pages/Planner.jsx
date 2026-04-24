import { useState, useEffect } from 'react'
import api from '@/api/axios'
import '@/css/pages/public/planner.css'

function Planner() {
    const [featuredTeachers, setFeaturedTeachers] = useState([])  // 컨텐츠 노출 담당자
    const [allTeachers, setAllTeachers]           = useState([])  // 전체 담당자
    const [searchInput, setSearchInput]           = useState('')
    const [keyword, setKeyword]                   = useState('')
    const [slideIdx, setSlideIdx]                 = useState(0)
    const [slideAnim, setSlideAnim]               = useState(true)

    useEffect(() => {
        // 컨텐츠 노출 담당자 (is_contents=1, admin_level=100001004)
        api.get('/managers/planners', { params: { is_contents: 1 } })
            .then(res => setFeaturedTeachers(res.data.data ?? []))
            .catch(() => {})

        // 전체 담당자
        api.get('/managers/planners')
            .then(res => setAllTeachers(res.data.data ?? []))
            .catch(() => {})
    }, [])

    // 자동 슬라이드
    useEffect(() => {
        if (featuredTeachers.length <= 1) return
        const timer = setInterval(() => {
            setSlideAnim(false)
            setTimeout(() => {
                setSlideIdx(prev => (prev + 1) % featuredTeachers.length)
                setSlideAnim(true)
            }, 300)
        }, 4000)
        return () => clearInterval(timer)
    }, [featuredTeachers])

    const currentTeacher = featuredTeachers[slideIdx]

    const handleSearch = (e) => {
        e.preventDefault()
        setKeyword(searchInput)
    }

    const filteredTeachers = keyword
        ? allTeachers.filter(t => t.name.includes(keyword) || (t.introduce ?? '').includes(keyword))
        : allTeachers

    return (
        <div className="planner-wrap">

            {/* ===== 상단 슬라이드 (컨텐츠 노출) ===== */}
            {featuredTeachers.length > 0 && (
                <div className="planner-featured">
                    <div className="planner-featured-label">Best</div>
                    <p className="planner-featured-sub">이달의 우수 담당자</p>
                    <div className={`planner-featured-card${slideAnim ? ' show' : ''}`}>
                        <div className="planner-featured-img">
                            {currentTeacher?.profile_img
                                ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${currentTeacher.profile_img}`} alt={currentTeacher.name} />
                                : <div className="planner-featured-img-placeholder" />
                            }
                        </div>
                        <div className="planner-featured-info">
                            <p className="planner-featured-name">
                                <span>{currentTeacher?.name}</span>
                                <span className="planner-featured-title">담당자</span>
                                <span className="planner-featured-fire">🔥</span>
                            </p>
                            <p className="planner-featured-introduce">{currentTeacher?.introduce ?? ''}</p>
                            <div className="planner-featured-btns">
                                <button className="planner-btn-outline">자세히 보기</button>
                                <button className="planner-btn-solid">상담문의하기</button>
                            </div>
                        </div>
                    </div>
                    {/* 닷 - 2개 이상일 때만 */}
                    {featuredTeachers.length > 1 && (
                        <div className="planner-featured-dots">
                            {featuredTeachers.map((_, i) => (
                                <div
                                    key={i}
                                    className={`planner-dot${i === slideIdx ? ' active' : ''}`}
                                    onClick={() => setSlideIdx(i)}
                                />
                            ))}
                        </div>
                    )}
                </div>
            )}

            {/* ===== 검색바 ===== */}
            <div className="planner-search-wrap">
                <form onSubmit={handleSearch} className="planner-search-form">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#aaa" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="플래너 검색"
                        value={searchInput}
                        onChange={e => setSearchInput(e.target.value)}
                    />
                </form>
            </div>

            {/* ===== 전체 담당자 목록 ===== */}
            <div className="planner-list">
                {filteredTeachers.length === 0 ? (
                    <p className="planner-empty">등록된 담당자가 없습니다.</p>
                ) : (
                    filteredTeachers.map(teacher => (
                        <div key={teacher.id} className="planner-card">
                            <div className="planner-card-img">
                                {teacher.profile_img
                                    ? <img src={`${import.meta.env.VITE_STORAGE_URL}/${teacher.profile_img}`} alt={teacher.name} />
                                    : <div className="planner-card-img-placeholder" />
                                }
                            </div>
                            <div className="planner-card-info">
                                <p className="planner-card-name">{teacher.name} 담당자</p>
                                <p className="planner-card-dept">{teacher.department ?? '한줄소개'}</p>
                                <p className="planner-card-introduce">{teacher.introduce ?? ''}</p>
                                <div className="planner-card-btns">
                                    <button className="planner-btn-outline-sm">자세히 보기</button>
                                    <button className="planner-btn-solid-sm">상담문의하기</button>
                                </div>
                            </div>
                        </div>
                    ))
                )}
            </div>

        </div>
    )
}

export default Planner
