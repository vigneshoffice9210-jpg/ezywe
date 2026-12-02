import { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import { useSite } from '../App.jsx';
import Icon from './Icon.jsx';
import { Mark } from './Brand.jsx';

const WHO = [
  { id: 'student', label: 'College student' },
  { id: 'fresher', label: 'Fresher / graduate' },
  { id: 'pro', label: 'Working professional' },
  { id: 'switch', label: 'Switching careers' },
];

const GOALS = [
  { id: 'build', label: 'Build apps & websites', cats: ['software-development'] },
  { id: 'data', label: 'Data, AI & analytics', cats: ['data-science-ai'] },
  { id: 'cloud', label: 'Cloud & DevOps', cats: ['cloud-devops'] },
  { id: 'test', label: 'Software testing', cats: ['software-testing'] },
  { id: 'market', label: 'Digital marketing', cats: ['digital-marketing'] },
];

const NOTE = {
  student: 'Great time to start — weekend batches fit around college.',
  fresher: 'These tracks include portfolio projects to strengthen your first job applications.',
  pro: 'Evening and weekend batches let you upskill without pausing work.',
  switch: 'Each of these starts from fundamentals, so no prior coding is assumed unless listed.',
};

/**
 * Rule-based course recommender presented as a chat assistant.
 */
export default function CourseFinder({ courses = [] }) {
  const { openEnquiry } = useSite();
  const [who, setWho] = useState(null);
  const [goal, setGoal] = useState(null);
  const [thinking, setThinking] = useState(false);
  const bodyRef = useRef(null);

  const picks = goal
    ? courses.filter((c) => c.categories?.some((cat) => goal.cats.includes(cat.slug))).slice(0, 3)
    : [];

  useEffect(() => {
    if (!goal) return;
    setThinking(true);
    const t = setTimeout(() => setThinking(false), 700);
    return () => clearTimeout(t);
  }, [goal]);

  useEffect(() => {
    const el = bodyRef.current;
    if (el) el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
  }, [who, goal, thinking]);

  const reset = () => { setWho(null); setGoal(null); };

  return (
    <div className="finder" aria-label="Smart course finder">
      <div className="finder__head">
        <span className="finder__avatar"><Mark id="finder-mk" /></span>
        <div>
          <strong>EzyWe Course Finder</strong>
          <span className="finder__status"><i /> Answer 2 quick questions</span>
        </div>
        {(who || goal) && (
          <button type="button" className="finder__reset" onClick={reset}>Start over</button>
        )}
      </div>

      <div className="finder__body" ref={bodyRef} aria-live="polite">
        <div className="bubble bubble--bot">Hi! 👋 Let’s find the right course for you. Which best describes you?</div>
        {!who && (
          <div className="finder__choices">
            {WHO.map((w) => <button key={w.id} type="button" onClick={() => setWho(w)}>{w.label}</button>)}
          </div>
        )}
        {who && <div className="bubble bubble--me">{who.label}</div>}

        {who && <div className="bubble bubble--bot">Nice. What do you want to work on?</div>}
        {who && !goal && (
          <div className="finder__choices">
            {GOALS.map((g) => <button key={g.id} type="button" onClick={() => setGoal(g)}>{g.label}</button>)}
          </div>
        )}
        {goal && <div className="bubble bubble--me">{goal.label}</div>}

        {goal && thinking && (
          <div className="bubble bubble--bot bubble--typing" aria-label="Finding courses"><i /><i /><i /></div>
        )}
        {goal && !thinking && (
          <>
            <div className="bubble bubble--bot">
              {picks.length ? <>Here’s where I’d start. {NOTE[who.id]}</> : <>Talk to a counsellor and we’ll map a path for you.</>}
            </div>
            <div className="finder__results">
              {picks.map((c) => (
                <Link key={c.path} to={c.path} className="finder__pick">
                  <span className="finder__pick-icon"><Icon name={c.icon} /></span>
                  <span>
                    <strong>{c.title}</strong>
                    <small>{[c.duration, c.level].filter(Boolean).join(' · ')}</small>
                  </span>
                  <Icon name="arrow" className="finder__go" />
                </Link>
              ))}
              <button type="button" className="btn btn--primary btn--sm" onClick={() => openEnquiry(picks[0]?.title || '')}>
                Talk to a counsellor
              </button>
            </div>
          </>
        )}
      </div>
    </div>
  );
}
