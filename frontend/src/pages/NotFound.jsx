import { Link } from 'react-router-dom';
import CourseCard from '../components/CourseCard.jsx';
import { Mark } from '../components/Brand.jsx';

export default function NotFound({ data }) {
  return (
    <section className="section notfound">
      <div className="container">
        <Mark className="notfound__mark" id="nf" />
        <h1>We couldn’t find that page</h1>
        <p>It may have moved. Try one of these popular courses, or browse the full list.</p>
        <p><Link to="/courses/" className="btn btn--primary">Browse all courses</Link> <Link to="/" className="btn btn--outline">Go home</Link></p>
        {data?.courses?.length > 0 && <div className="grid grid--3 notfound__grid">{data.courses.map((c) => <CourseCard key={c.id} course={c} />)}</div>}
      </div>
    </section>
  );
}
