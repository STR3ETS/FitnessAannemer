// Draaien met: node --test tests/js/herkomst.test.js
import test from 'node:test';
import assert from 'node:assert/strict';
import { bepaalHerkomst } from '../../resources/js/herkomst.js';

const site = 'https://fitnessaannemer.nl';

test('Google Ads-klik met gclid is google / cpc, ook met google.com als verwijzer', () => {
    const h = bepaalHerkomst(`${site}/onze-merken/gym80?gad_source=1&gad_campaignid=22720377977&gbraid=abc&gclid=xyz`, 'https://www.google.com/');
    assert.deepEqual(h, { utm_source: 'google', utm_medium: 'cpc', utm_campaign: '22720377977', utm_term: '', utm_content: '' });
});

test('Google Ads-klik via YouTube of zonder verwijzer is ook google / cpc', () => {
    assert.equal(bepaalHerkomst(`${site}/ebooks/starten-sportschool?gad_source=2&gclid=xyz`, 'https://youtube.com/').utm_medium, 'cpc');
    assert.equal(bepaalHerkomst(`${site}/?gbraid=abc`, '').utm_source, 'google');
    assert.equal(bepaalHerkomst(`${site}/?wbraid=abc`, '').utm_medium, 'cpc');
});

test('utm-parameters in de URL gaan voor op de klik-id', () => {
    const h = bepaalHerkomst(`${site}/?utm_source=google&utm_medium=cpc&utm_campaign=gym80&gclid=xyz&gad_campaignid=1`, 'https://www.google.com/');
    assert.deepEqual(h, { utm_source: 'google', utm_medium: 'cpc', utm_campaign: 'gym80', utm_term: '', utm_content: '' });
});

test('Facebook-advertentie met utm-tags blijft werken', () => {
    const h = bepaalHerkomst(`${site}/ebooks/pilates?utm_source=facebook&utm_medium=ads&utm_campaign=lease&utm_term=t&utm_content=c&fbclid=1`, 'https://l.facebook.com/');
    assert.deepEqual(h, { utm_source: 'facebook', utm_medium: 'ads', utm_campaign: 'lease', utm_term: 't', utm_content: 'c' });
});

test('gewone Google-zoekopdracht blijft google / organic', () => {
    assert.deepEqual(bepaalHerkomst(`${site}/`, 'https://www.google.com/'), { utm_source: 'google', utm_medium: 'organic', utm_campaign: '', utm_term: '', utm_content: '' });
    assert.equal(bepaalHerkomst(`${site}/projecten`, 'https://www.google.nl/').utm_medium, 'organic');
});

test('social en andere sites', () => {
    assert.deepEqual(bepaalHerkomst(`${site}/`, 'https://l.instagram.com/'), { utm_source: 'instagram', utm_medium: 'organic', utm_campaign: '', utm_term: '', utm_content: '' });
    assert.deepEqual(bepaalHerkomst(`${site}/`, 'https://chatgpt.com/'), { utm_source: 'chatgpt.com', utm_medium: 'referral', utm_campaign: '', utm_term: '', utm_content: '' });
});

test('interne klik of geen verwijzer zegt niets nieuws', () => {
    assert.equal(bepaalHerkomst(`${site}/vrijblijvend-adviesgesprek`, `${site}/onze-merken/gym80?gclid=xyz`), null);
    assert.equal(bepaalHerkomst(`${site}/`, ''), null);
    assert.equal(bepaalHerkomst('http://127.0.0.1:8123/vrijblijvend-adviesgesprek', 'http://127.0.0.1:8123/onze-merken/gym80'), null);
});
