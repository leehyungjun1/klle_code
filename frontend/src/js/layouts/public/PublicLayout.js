export const navItems = [
    { label: '홈',      path: '/' },
    { label: '센터소개', path: '/about' },
    { label: '교육과정', path: '/curriculum' },
    { label: '담당자',  path: '/planner' },
    { label: '후기',   path: '/review' },
]

export function openUrl(url) {
    if (url) window.open(url, '_blank')
}
