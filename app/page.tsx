import Link from 'next/link'
import { Button } from '@/components/ui/button'

export default function Home() {
  return (
    <main className="flex flex-col items-center justify-center min-h-screen bg-background">
      <div className="text-center space-y-6">
        <h1 className="text-4xl font-bold text-foreground">Online Voting System</h1>
        <p className="text-lg text-muted-foreground">
          A secure and reliable voting platform
        </p>
        <div className="flex gap-4 justify-center">
          <Link href="/login">
            <Button variant="default" size="lg">
              Login
            </Button>
          </Link>
          <Link href="/vote">
            <Button variant="outline" size="lg">
              Vote
            </Button>
          </Link>
        </div>
      </div>
    </main>
  )
}
