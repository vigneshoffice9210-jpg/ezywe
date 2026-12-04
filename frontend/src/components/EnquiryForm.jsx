import { useId, useRef, useState } from 'react';
import { useSite } from '../App.jsx';
import { sendEnquiry } from '../lib/api.js';
import Icon from './Icon.jsx';

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function validate(name, v) {
  if (name === 'name' && v.trim().length < 2) return 'Enter your name.';
  if (name === 'email' && !EMAIL_RE.test(v.trim())) return 'Enter a valid email address, like name@example.com.';
  if (name === 'phone' && v.replace(/\D/g, '').length < 8) return 'Enter a phone number with at least 8 digits.';
  if (name === 'company' && v.trim().length < 2) return 'Enter your company name.';
  return '';
}

export default function EnquiryForm({ course = '', compact = false, corporate = false, submitLabel = 'Request a call back', onDone }) {
  const { site } = useSite();
  const uid = useId();
  const formRef = useRef(null);
  const [values, setValues] = useState({ name: '', email: '', phone: '', course, mode: corporate ? 'Online (live virtual)' : 'Online', company: '', team_size: '11–50', message: '', website: '', type: corporate ? 'corporate' : 'course' });
  const [errors, setErrors] = useState({});
  const [touched, setTouched] = useState({});
  const [state, setState] = useState('idle'); // idle | sending | done | error
  const [serverMsg, setServerMsg] = useState('');

  const set = (k) => (e) => {
    const v = e.target.value;
    setValues((s) => ({ ...s, [k]: v }));
    if (errors[k] && !validate(k, v)) setErrors((s) => ({ ...s, [k]: '' })); // clear instantly when fixed
  };
  const blur = (k) => () => {
    setTouched((t) => ({ ...t, [k]: true }));
    setErrors((s) => ({ ...s, [k]: validate(k, values[k]) }));
  };

  async function submit(e) {
    e.preventDefault();
    const next = { name: validate('name', values.name), email: validate('email', values.email), phone: validate('phone', values.phone) };
    if (corporate) next.company = validate('company', values.company);
    setErrors(next);
    setTouched({ name: true, email: true, phone: true, company: true });
    const firstBad = Object.keys(next).find((k) => next[k]);
    if (firstBad) {
      formRef.current?.querySelector(`[name="${firstBad}"]`)?.focus();
      return;
    }
    setState('sending');
    setServerMsg('');
    const r = await sendEnquiry({ ...values, source: window.location.href });
    if (r.ok) {
      setState('done');
      onDone && onDone();
    } else {
      setState('error');
      if (r.errors) setErrors(r.errors);
      setServerMsg(r.message || 'We couldn’t send your request. Check your connection and try again, or call us directly.');
    }
  }

  if (state === 'done') {
    return (
      <div className="form-success" role="status">
        <span className="form-success__icon"><Icon name="check" size={28} /></span>
        <h3>Thanks, {values.name.split(' ')[0]}!</h3>
        <p>{corporate ? `Our corporate training team will contact you to plan a programme for ${values.company || 'your team'}.` : <>Our counsellor will call you within one working day{values.course ? ` about ${values.course}` : ''}.</>}</p>
      </div>
    );
  }

  const field = (k, label, type = 'text', extra = {}) => (
    <div className={`field${errors[k] && touched[k] ? ' has-error' : ''}`}>
      <label htmlFor={`${uid}-${k}`}>{label}</label>
      <input
        id={`${uid}-${k}`}
        name={k}
        type={type}
        value={values[k]}
        onChange={set(k)}
        onBlur={blur(k)}
        aria-invalid={!!(errors[k] && touched[k])}
        aria-describedby={errors[k] && touched[k] ? `${uid}-${k}-err` : undefined}
        {...extra}
      />
      {errors[k] && touched[k] && <p className="field__error" id={`${uid}-${k}-err`}>{errors[k]}</p>}
    </div>
  );

  return (
    <form ref={formRef} className={`enquiry-form${compact ? ' enquiry-form--compact' : ''}`} onSubmit={submit} noValidate>
      {corporate ? (
        <>
          <div className="field-row">
            {field('name', 'Your name', 'text', { autoComplete: 'name', required: true })}
            {field('company', 'Company', 'text', { autoComplete: 'organization', required: true })}
          </div>
          <div className="field-row">
            {field('email', 'Work email', 'email', { autoComplete: 'email', required: true })}
            {field('phone', 'Phone', 'tel', { autoComplete: 'tel', inputMode: 'tel', required: true })}
          </div>
          <div className="field-row">
            <div className="field">
              <label htmlFor={`${uid}-team`}>Team size</label>
              <select id={`${uid}-team`} name="team_size" value={values.team_size} onChange={set('team_size')}>
                {['1–10', '11–50', '51–200', '200+'].map((o) => <option key={o}>{o}</option>)}
              </select>
            </div>
            <div className="field">
              <label htmlFor={`${uid}-delivery`}>Delivery</label>
              <select id={`${uid}-delivery`} name="mode" value={values.mode} onChange={set('mode')}>
                {['Online (live virtual)', 'On-site at our office', 'At the EzyWe centre', 'Hybrid'].map((o) => <option key={o}>{o}</option>)}
              </select>
            </div>
          </div>
          <div className="field">
            <label htmlFor={`${uid}-course`}>Training needed</label>
            <select id={`${uid}-course`} name="course" value={values.course} onChange={set('course')}>
              <option value="">Custom programme / not sure yet</option>
              {(site.courses || []).map((c) => <option key={c.path} value={c.title}>{c.title}</option>)}
            </select>
          </div>
          <div className="field">
            <label htmlFor={`${uid}-message`}>Goals or topics <span className="optional">(optional)</span></label>
            <textarea id={`${uid}-message`} name="message" rows="3" value={values.message} onChange={set('message')} />
          </div>
        </>
      ) : (
      <>
      {field('name', 'Full name', 'text', { autoComplete: 'name', required: true })}
      <div className="field-row">
        {field('phone', 'Phone', 'tel', { autoComplete: 'tel', inputMode: 'tel', required: true })}
        {field('email', 'Email', 'email', { autoComplete: 'email', required: true })}
      </div>
      <div className="field-row">
        <div className="field">
          <label htmlFor={`${uid}-course`}>Course</label>
          <select id={`${uid}-course`} name="course" value={values.course} onChange={set('course')}>
            <option value="">Help me choose</option>
            {(site.courses || []).map((c) => <option key={c.path} value={c.title}>{c.title}</option>)}
          </select>
        </div>
        <div className="field">
          <label htmlFor={`${uid}-mode`}>Preferred mode</label>
          <select id={`${uid}-mode`} name="mode" value={values.mode} onChange={set('mode')}>
            <option>Online</option>
            <option>Classroom</option>
            <option>Either</option>
          </select>
        </div>
      </div>
      {!compact && (
        <div className="field">
          <label htmlFor={`${uid}-message`}>Message <span className="optional">(optional)</span></label>
          <textarea id={`${uid}-message`} name="message" rows="3" value={values.message} onChange={set('message')} />
        </div>
      )}
      </>
      )}
      <div className="hp" aria-hidden="true">
        <label htmlFor={`${uid}-website`}>Website</label>
        <input id={`${uid}-website`} name="website" tabIndex={-1} autoComplete="off" value={values.website} onChange={set('website')} />
      </div>
      {serverMsg && <p className="form-alert" role="alert">{serverMsg}</p>}
      <button type="submit" className="btn btn--primary btn--block" disabled={state === 'sending'}>
        {state === 'sending' ? 'Sending…' : submitLabel}
      </button>
      <p className="form-note"><Icon name="shield" /> {corporate ? 'We’ll only use your details to discuss your training needs.' : 'We’ll only use your details to contact you about courses.'}</p>
    </form>
  );
}
