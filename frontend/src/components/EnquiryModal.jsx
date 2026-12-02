import { useEffect, useRef } from 'react';
import EnquiryForm from './EnquiryForm.jsx';
import Icon from './Icon.jsx';

export default function EnquiryModal({ course, onClose }) {
  const ref = useRef(null);
  const prev = useRef(null);

  useEffect(() => {
    prev.current = document.activeElement;
    document.documentElement.classList.add('modal-open');
    const t = setTimeout(() => ref.current?.querySelector('input')?.focus(), 30);
    const onKey = (e) => {
      if (e.key === 'Escape') onClose();
      if (e.key === 'Tab' && ref.current) {
        const f = ref.current.querySelectorAll('button, input, select, textarea, a[href]');
        const first = f[0];
        const last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    };
    window.addEventListener('keydown', onKey);
    return () => {
      clearTimeout(t);
      window.removeEventListener('keydown', onKey);
      document.documentElement.classList.remove('modal-open');
      prev.current?.focus?.();
    };
  }, [onClose]);

  return (
    <div className="modal" onMouseDown={(e) => e.target === e.currentTarget && onClose()}>
      <div className="modal__panel" ref={ref} role="dialog" aria-modal="true" aria-labelledby="enq-title">
        <button type="button" className="modal__close" onClick={onClose} aria-label="Close">
          <Icon name="close" size={22} />
        </button>
        <span className="eyebrow">Free counselling · Demo class</span>
        <h2 id="enq-title">{course ? `Enquire about ${course}` : 'Book your free demo class'}</h2>
        <p className="modal__lead">Share your details and a counsellor will call you with the syllabus, fees and next batch dates.</p>
        <EnquiryForm course={course} compact submitLabel="Get a call back" />
      </div>
    </div>
  );
}
