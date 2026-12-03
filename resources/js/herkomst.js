export const UTM_VELDEN = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

// Google Ads zet bij auto-tagging geen utm-tags in de URL, alleen deze klik-id's.
const GOOGLE_ADS_KLIK = ['gclid', 'gbraid', 'wbraid', 'gad_source'];

const ZOEKMACHINES = { 'google.com': 'google', 'google.nl': 'google', 'google.be': 'google', 'google.de': 'google', 'googleapis.com': 'google', 'googleusercontent.com': 'google', 'bing.com': 'bing', 'yahoo.com': 'yahoo', 'duckduckgo.com': 'duckduckgo', 'ecosia.org': 'ecosia' };
const SOCIAL = { 'facebook.com': 'facebook', 'l.facebook.com': 'facebook', 'lm.facebook.com': 'facebook', 'm.facebook.com': 'facebook', 'instagram.com': 'instagram', 'l.instagram.com': 'instagram', 't.co': 'twitter', 'linkedin.com': 'linkedin', 'tiktok.com': 'tiktok', 'youtube.com': 'youtube', 'm.youtube.com': 'youtube' };

const herkomst = (source, medium, campaign = '', term = '', content = '') => ({
    utm_source: source, utm_medium: medium, utm_campaign: campaign, utm_term: term, utm_content: content,
});

/**
 * Waar komt dit bezoek vandaan? Geeft altijd alle vijf de velden terug, zodat een oude
 * campagne niet blijft hangen bij een nieuwe bron. Null: dit bezoek zegt niets nieuws
 * (interne klik of geen verwijzer).
 */
export function bepaalHerkomst(href, referrer) {
    const pagina = new URL(href);
    const params = pagina.searchParams;

    if (UTM_VELDEN.some(p => params.has(p))) {
        return herkomst(...UTM_VELDEN.map(p => params.get(p) || ''));
    }

    // Moet vóór de verwijzer: een advertentieklik komt óók van google.com of youtube.com.
    if (GOOGLE_ADS_KLIK.some(p => params.get(p))) {
        return herkomst('google', 'cpc', params.get('gad_campaignid') || '');
    }

    if (!referrer) return null;

    let host;
    try {
        host = new URL(referrer).hostname.replace('www.', '');
    } catch (e) {
        return null;
    }

    if (host === pagina.hostname.replace('www.', '')) return null;

    if (ZOEKMACHINES[host]) return herkomst(ZOEKMACHINES[host], 'organic');
    if (SOCIAL[host]) return herkomst(SOCIAL[host], 'organic');
    if (host && !host.includes('fitnessaannemer')) return herkomst(host, 'referral');

    return null;
}
