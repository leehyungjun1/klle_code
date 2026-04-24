import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import api from '../../../api/axios'
import * as FC from '../../../components/admin/FormComponents.jsx'
import { useForm } from '../../../hooks/useForm'
import PageHeader from '../../../components/admin/PageHeader'
import { useSettingCodes } from '../../../hooks/useSettingCodes'
import { useAdminAuth } from '../../../context/AdminAuthContext'
import { showAlert } from '@/utils/modal'


function AdminRegister() {
    const navigate = useNavigate()
    const { token } = useAdminAuth()
    // 코드 목록
    const positionCodes = useSettingCodes('100002', token) // 직급
    const jobTitleCodes = useSettingCodes('100003', token) // 직책
    const levelCodes  = useSettingCodes('100001', token) // 등급

    const [depth1Cats, setDepth1Cats] = useState([])
    const [depth2Cats, setDepth2Cats] = useState({})
    const [openDepth1, setOpenDepth1] = useState({})

    const {
        form,
        setForm,
        errors,
        setErrors,
        handleChange,
        handlePhoneChange,
        handleAddressSearch,
    } = useForm({
        admin_id        : '',
        password        : '',
        password_confirm: '',
        name            : '',
        nickname        : '',
        mobile          : '',
        email_id        : '',
        email_domain    : '',
        phone           : '',
        phone_ext       : '',
        emp_type        : '',
        department      : '',
        position        : '',
        job_title       : '',
        postcode        : '',
        address1        : '',
        address2        : '',
        is_active       : '1002',
    })

    useEffect(() => {
        api.get('/admin/products/categories', {
            params: { depth: 0 },
            headers: { Authorization: `Bearer ${token}` },
        }).then(res => {
            const d1 = res.data.data?.list ?? res.data.data ?? []
            setDepth1Cats(d1)
            d1.forEach(cat => {
                api.get('/admin/products/categories', {
                    params: { depth: 1, parent_id: cat.id },
                    headers: { Authorization: `Bearer ${token}` },
                }).then(r => {
                    setDepth2Cats(prev => ({ ...prev, [cat.id]: r.data.data?.list ?? r.data.data ?? [] }))
                }).catch(() => {})
            })
        }).catch(() => {})
    }, [token])

    const [loading, setLoading] = useState(false)
    const [profileImg, setProfileImg]         = useState(null)
    const [profilePreview, setProfilePreview] = useState(null)
    const [selectedCourses, setSelectedCourses] = useState([])

    const handleProfileImg = (e) => {
        const file = e.target.files[0]
        if (!file) return
        setProfileImg(file)
        setProfilePreview(URL.createObjectURL(file))
    }

    const handleParentCheck = (parentId, checked) => {
        const children = (depth2Cats[parentId] ?? []).map(c => String(c.id))
        if (checked) {
            setSelectedCourses(prev => [...new Set([...prev, ...children])])
        } else {
            setSelectedCourses(prev => prev.filter(c => !children.includes(c)))
        }
    }

    const handleChildCheck = (id, checked) => {
        const sid = String(id)
        if (checked) {
            setSelectedCourses(prev => [...prev, sid])
        } else {
            setSelectedCourses(prev => prev.filter(c => c !== sid))
        }
    }

    const handleSubmit = async (e) => {
        e?.preventDefault()
        setErrors({})

        if (form.password !== form.password_confirm) {
            setErrors({ password_confirm: '비밀번호가 일치하지 않습니다.' })
            return
        }

        setLoading(true)

        try {
            const formData = new FormData()
            Object.entries(form).forEach(([key, val]) => {
                formData.append(key, val ?? '')
            })
            formData.append('email', `${form.email_id}@${form.email_domain}`)
            formData.append('courses', JSON.stringify(selectedCourses))
            if (profileImg) formData.append('profile_img', profileImg)

            await api.post('/admin/managers', formData, {
                headers: { Authorization: `Bearer ${token}` }
                // Content-Type 지정 없이!
            })
            showAlert('success', '등록 완료', '관리자가 등록되었습니다.', () => {
                navigate('/admin/managers')
            })
        } catch (err) {
            const msg = err.response?.data?.message
            if (typeof msg === 'object') {
                setErrors(msg)
            } else {
                showAlert('error', '등록 실패', msg || '등록 실패')
            }
        } finally {
            setLoading(false)
        }
    }

    return (
        <div>
            {/* 페이지 헤더 */}
            <PageHeader
                title="관리자 가입 신청"
                breadcrumbs={[
                    { label: '관리자 관리', path: '/admin/managers' },
                    { label: '관리자 가입' },
                ]}
                actions={
                    <>
                        <button
                            onClick={() => navigate('/admin/managers')}
                            className="border border-gray-300 text-sm px-4 py-1.5 rounded hover:bg-gray-50"
                        >
                            목록
                        </button>
                        <button
                            onClick={handleSubmit}
                            disabled={loading}
                            className="bg-red-500 text-white text-sm px-4 py-1.5 rounded hover:bg-red-600 disabled:opacity-50"
                        >
                            {loading ? '처리 중...' : '저장'}
                        </button>
                    </>
                }
            />

            <div className="bg-white rounded-lg shadow p-6">

                {/* 일반 에러 */}
                {errors.general && (
                    <div className="bg-red-100 text-red-600 text-sm p-3 rounded mb-4">
                        {errors.general}
                    </div>
                )}

                {/* 2단 그리드 */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-x-8">

                    {/* ===== 기본 정보 ===== */}
                    <FC.SectionTitle title="기본 정보" />

                    <div className="border border-gray-100 rounded p-3">
                        {/* 프로필 사진 */}
                        <FC.Row label="프로필 사진">
                            <div className="flex items-center gap-3">
                                <div className="w-20 h-20 rounded-full border border-gray-200 overflow-hidden bg-gray-50 flex items-center justify-center shrink-0">
                                    {profilePreview
                                        ? <img src={profilePreview} alt="프로필" className="w-full h-full object-cover" />
                                        : <span className="text-gray-300 text-xs">사진없음</span>
                                    }
                                </div>
                                <label className="cursor-pointer bg-gray-100 text-gray-600 text-xs px-3 py-1.5 rounded hover:bg-gray-200">
                                    사진 선택
                                    <input type="file" accept="image/*" onChange={handleProfileImg} className="hidden" />
                                </label>
                            </div>
                        </FC.Row>
                        <FC.Row label="아이디" required>
                            <input type="text" name="admin_id" placeholder="아이디 (4자 이상)" value={form.admin_id} onChange={handleChange} className={FC.inputClass} />
                            {errors.admin_id && <p className="text-red-500 text-xs mt-1">{errors.admin_id}</p>}
                        </FC.Row>
                        <FC.Row label="이름" required>
                            <input type="text" name="name" placeholder="이름" value={form.name} onChange={handleChange} className={FC.inputClass} />
                            {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
                        </FC.Row>
                    </div>

                    {/* ===== 비밀번호 ===== */}
                    <div className="border border-gray-100 rounded p-3">
                        <FC.Row label="비밀번호" required>
                            <input type="password" name="password" placeholder="비밀번호 (6자 이상)" value={form.password} onChange={handleChange} className={FC.inputClass} />
                            {errors.password && <p className="text-red-500 text-xs mt-1">{errors.password}</p>}
                        </FC.Row>
                        <FC.Row label="비밀번호 확인" required>
                            <input type="password" name="password_confirm" placeholder="비밀번호 확인" value={form.password_confirm} onChange={handleChange} className={FC.inputClass} />
                            {errors.password_confirm && <p className="text-red-500 text-xs mt-1">{errors.password_confirm}</p>}
                        </FC.Row>
                        <FC.Row label="닉네임">
                            <input type="text" name="nickname" placeholder="닉네임" value={form.nickname} onChange={handleChange} className={FC.inputClass} />
                        </FC.Row>
                    </div>

                    {/* ===== 연락처 정보 ===== */}
                    <FC.SectionTitle title="연락처 정보" />

                    <div className="border border-gray-100 rounded p-3">
                        <FC.Row label="휴대폰" required>
                            <input
                                type="text"
                                name="mobile"
                                placeholder="010-0000-0000"
                                value={form.mobile}
                                onChange={handlePhoneChange}
                                className={FC.inputClass}
                            />
                            {errors.mobile && <p className="text-red-500 text-xs mt-1">{errors.mobile}</p>}
                        </FC.Row>
                        <FC.Row label="이메일" required>
                            <div className="flex items-center gap-1">
                                <input type="text" name="email_id" placeholder="이메일 아이디" value={form.email_id} onChange={handleChange} className={FC.inputClass} />
                                <span className="text-gray-500 text-sm shrink-0">@</span>
                                <input type="text" name="email_domain" placeholder="도메인" value={form.email_domain} onChange={handleChange} className={FC.inputClass} />
                                <select name="email_domain" value={form.email_domain} onChange={handleChange} className={FC.selectClass}>
                                    <option value="">직접입력</option>
                                    <option value="gmail.com">gmail.com</option>
                                    <option value="naver.com">naver.com</option>
                                    <option value="daum.net">daum.net</option>
                                    <option value="kakao.com">kakao.com</option>
                                    <option value="nate.com">nate.com</option>
                                </select>
                            </div>
                            {errors.email && <p className="text-red-500 text-xs mt-1">{errors.email}</p>}
                        </FC.Row>
                    </div>

                    <div className="border border-gray-100 rounded p-3">
                        <FC.Row label="전화번호">
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    name="phone"
                                    placeholder="02-0000-0000"
                                    value={form.phone}
                                    onChange={handlePhoneChange}
                                    className={FC.inputClass}
                                />
                                <input
                                    type="text"
                                    name="phone_ext"
                                    placeholder="내선"
                                    value={form.phone_ext}
                                    onChange={handleChange}
                                    className="w-20 border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-blue-400"
                                />
                            </div>
                        </FC.Row>
                    </div>

                    {/* ===== 직원 정보 ===== */}
                    <FC.SectionTitle title="직원 정보" />

                    <div className="border border-gray-100 rounded p-3">
                        <FC.Row label="직원여부">
                            <select name="emp_type" value={form.emp_type} onChange={handleChange} className={FC.selectClass}>
                                <option value="">= 선택 =</option>
                                <option value="1001">직원</option>
                                <option value="1002">비정규직</option>
                                <option value="1003">아르바이트</option>
                                <option value="1004">파견직</option>
                                <option value="1005">퇴사자</option>
                            </select>
                        </FC.Row>
                        <FC.Row label="부서">
                            <input type="text" name="department" placeholder="부서" value={form.department} onChange={handleChange} className={FC.inputClass} />
                        </FC.Row>
                        <FC.Row label="등급">
                            <select name="admin_level" value={form.admin_level} onChange={handleChange} className={FC.selectClass + ' w-full'}>
                                <option value="">= 선택 =</option>
                                {levelCodes.map(opt => (
                                    <option key={opt.id} value={opt.code}>{opt.name}</option>
                                ))}
                            </select>
                        </FC.Row>
                    </div>

                    <div className="border border-gray-100 rounded p-3">
                        <FC.Row label="직급">
                            <select name="position" value={form.position} onChange={handleChange} className={FC.selectClass + ' w-full'}>
                                <option value="">= 선택 =</option>
                                {positionCodes.map(opt => (
                                    <option key={opt.id} value={opt.code}>{opt.name}</option>
                                ))}
                            </select>
                        </FC.Row>
                        <FC.Row label="직책">
                            <select name="job_title" value={form.job_title} onChange={handleChange} className={FC.selectClass + ' w-full'}>
                                <option value="">= 선택 =</option>
                                {jobTitleCodes.map(opt => (
                                    <option key={opt.id} value={opt.code}>{opt.name}</option>
                                ))}
                            </select>
                        </FC.Row>
                        <FC.Row label="승인여부">
                            <div className="flex items-center gap-4 pt-1.5">
                                <label className="flex items-center gap-1.5 text-sm cursor-pointer">
                                    <input
                                        type="radio"
                                        name="is_active"
                                        value="1002"
                                        checked={form.is_active === '1002'}
                                        onChange={handleChange}
                                        className="accent-orange-500"
                                    />
                                    승인
                                </label>
                                <label className="flex items-center gap-1.5 text-sm cursor-pointer">
                                    <input
                                        type="radio"
                                        name="is_active"
                                        value="1001"
                                        checked={form.is_active === '1001'}
                                        onChange={handleChange}
                                        className="accent-orange-500"
                                    />
                                    미승인
                                </label>
                            </div>
                        </FC.Row>
                    </div>

                    {/* ===== 주소 정보 ===== */}
                    <FC.SectionTitle title="주소 정보" />

                    <div className="border border-gray-100 rounded p-3 sm:col-span-2">
                        <FC.Row label="주소">
                            <div className="flex flex-col gap-2">
                                <div className="flex gap-2">
                                    <input
                                        type="text"
                                        name="postcode"
                                        placeholder="우편번호"
                                        value={form.postcode}
                                        readOnly
                                        className="w-36 border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none"
                                    />
                                    <button
                                        type="button"
                                        onClick={() => handleAddressSearch('postcode', 'address1')}
                                        className="shrink-0 bg-gray-400 text-white text-sm px-3 py-1.5 rounded hover:bg-gray-500"
                                    >
                                        우편번호찾기
                                    </button>
                                </div>
                                <input
                                    type="text"
                                    name="address1"
                                    placeholder="기본주소"
                                    value={form.address1}
                                    readOnly
                                    className={FC.inputClass}
                                />
                                <input
                                    type="text"
                                    name="address2"
                                    placeholder="상세주소"
                                    value={form.address2}
                                    onChange={handleChange}
                                    className={FC.inputClass}
                                />
                            </div>
                        </FC.Row>
                    </div>

                    {/* ===== 담당 교육과정 ===== */}
                    <FC.SectionTitle title="담당 교육과정" />

                    <div className="border border-gray-100 rounded p-3 sm:col-span-2">
                        <FC.Row label="담당 과정">
                            {depth1Cats.length === 0 ? (
                                <p className="text-sm text-gray-400">등록된 교육과정이 없습니다.</p>
                            ) : (
                                <div className="flex flex-col gap-2">
                                    {depth1Cats.map(d1 => {
                                        const children = depth2Cats[d1.id] ?? []
                                        const checkedChildren = children.filter(c => selectedCourses.includes(String(c.id)))
                                        const isAllChecked = children.length > 0 && checkedChildren.length === children.length
                                        const isPartial    = checkedChildren.length > 0 && !isAllChecked

                                        return (
                                            <div key={d1.id} className="border border-gray-100 rounded p-2">
                                                <label className="flex items-center gap-2 font-medium text-sm cursor-pointer mb-2">
                                                    <input
                                                        type="checkbox"
                                                        checked={isAllChecked}
                                                        ref={el => { if (el) el.indeterminate = isPartial }}
                                                        onChange={e => handleParentCheck(d1.id, e.target.checked)}
                                                        className="accent-red-500"
                                                    />
                                                    {d1.name}
                                                </label>
                                                {children.length > 0 && (
                                                    <div className="flex flex-wrap gap-x-4 gap-y-1.5 pl-5">
                                                        {children.map(d2 => (
                                                            <label key={d2.id} className="flex items-center gap-1.5 text-sm cursor-pointer">
                                                                <input
                                                                    type="checkbox"
                                                                    checked={selectedCourses.includes(String(d2.id))}
                                                                    onChange={e => handleChildCheck(d2.id, e.target.checked)}
                                                                    className="accent-red-500"
                                                                />
                                                                {d2.name}
                                                            </label>
                                                        ))}
                                                    </div>
                                                )}
                                            </div>
                                        )
                                    })}
                                </div>
                            )}
                        </FC.Row>
                    </div>

                </div>
            </div>
        </div>
    )
}

export default AdminRegister