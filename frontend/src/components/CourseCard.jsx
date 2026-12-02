import { Link } from 'react-router-dom';
import { prefetch } from '../lib/api.js';
import { formatDate } from './Bits.jsx';
import Icon from './Icon.jsx';
import { CourseBanner, themeOf } from './Visuals.jsx';

export default function CourseCard({ course, headingLevel = 3 }) {
  const H = `h${headingLevel}`;
  const cat = course.categories?.[0];
  const theme = themeOf(cat?.slug);
  return (
    <article className={`course-card ${theme}`} onMouseEnter={() => prefetch(course.path)}>
      <CourseBanner course={course} theme={theme} />
      <div className="course-card__body">
        {cat && <span className="course-card__cat">{cat.name}</span>}
        <H className="course-card__title">
          <Link to={course.path}>{course.title}</Link>
        </H>
        <p className="course-card__text">{course.excerpt}</p>
        <ul className="course-card__meta" aria-label="Course details">
          {course.duration && <li><Icon name="clock" />{course.duration}</li>}
          {course.mode && <li><Icon name="laptop" />{course.mode}</li>}
          {course.level && <li><Icon name="target" />{course.level}</li>}
        </ul>
        <div className="course-card__foot">
          <span className="course-card__next">
            {course.next ? <><small>Next batch</small>{formatDate(course.next)}</> : <><small>Batches</small>Every month</>}
          </span>
          <span className="course-card__cta" aria-hidden="true">View details <Icon name="arrow" /></span>
        </div>
      </div>
    </article>
  );
}
